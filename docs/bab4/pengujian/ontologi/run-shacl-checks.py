import json, os, subprocess, sys, re
from pathlib import Path
root=str(Path(__file__).resolve().parents[3])
cp=open(os.path.join(root,'tools/validation/target/classpath.txt')).read().strip()
def run(cmd, timeout=180):
    p=subprocess.run(cmd, shell=True, cwd=root, capture_output=True, text=True, timeout=timeout)
    return p.returncode, p.stdout + p.stderr

# prepare merged files like validate.sh
import tempfile, shutil
tmp='/tmp/opencode/shaclrun'
os.makedirs(tmp, exist_ok=True)
for name, inputs in [('shapes.ttl',['ontology/population-administration.ttl','ontology/population-shapes.ttl']),
                    ('data.ttl',['ontology/population-administration.ttl','ontology/synthetic-individuals.ttl']),
                    ('data-invalid.ttl',['ontology/population-administration.ttl','ontology/fixtures/invalid-document.ttl'])]:
    cmd=f"java -cp '{cp}' riotcmd.riot --syntax=turtle --output=Turtle {' '.join(inputs)} > {tmp}/{name}"
    rc,out=run(cmd)
    if rc!=0:
        print('MERGE FAIL',name, out[:500])
        sys.exit(1)

# run shacl on valid
rc_valid,out_valid=run(f"java -cp '{cp}' shacl.shacl validate --shapes {tmp}/shapes.ttl --data {tmp}/data.ttl --text")
# run shacl on invalid
rc_inv,out_inv=run(f"java -cp '{cp}' shacl.shacl validate --shapes {tmp}/shapes.ttl --data {tmp}/data-invalid.ttl --text")

# also capture turtle reports for parsing
run(f"java -cp '{cp}' shacl.shacl validate --shapes {tmp}/shapes.ttl --data {tmp}/data.ttl > {tmp}/report-valid.ttl")
run(f"java -cp '{cp}' shacl.shacl validate --shapes {tmp}/shapes.ttl --data {tmp}/data-invalid.ttl > {tmp}/report-invalid.ttl")

# parse reports via SPARQL
q="""PREFIX sh: <http://www.w3.org/ns/shacl#>
SELECT ?focus ?path ?severity ?message ?sourceShape ?constraint WHERE {
  ?r a sh:ValidationResult .
  OPTIONAL { ?r sh:focusNode ?focus }
  OPTIONAL { ?r sh:resultPath ?path }
  OPTIONAL { ?r sh:resultSeverity ?severity }
  OPTIONAL { ?r sh:resultMessage ?message }
  OPTIONAL { ?r sh:sourceShape ?sourceShape }
  OPTIONAL { ?r sh:sourceConstraintComponent ?constraint }
}"""
open(tmp+'/q.rq','w').write(q)
rc, out_vq = run(f"java -cp '{cp}' arq.query --data={tmp}/report-valid.ttl --query={tmp}/q.rq --results=TSV")
rc2,out_iq = run(f"java -cp '{cp}' arq.query --data={tmp}/report-invalid.ttl --query={tmp}/q.rq --results=TSV")

def parse_tsv(tsv):
    lines=[l for l in tsv.strip().splitlines() if l.strip()]
    if not lines: return []
    hdr=lines[0].split('\t')
    rows=[]
    for line in lines[1:]:
        parts=line.split('\t')
        parts += ['']*(len(hdr)-len(parts))
        rows.append(dict(zip(hdr,parts)))
    return rows

valid_rows=parse_tsv(out_vq)
inv_rows=parse_tsv(out_iq)

# count shapes
q_shapes="""PREFIX sh: <http://www.w3.org/ns/shacl#>
SELECT ?shape WHERE { ?shape a sh:NodeShape } ORDER BY ?shape"""
open(tmp+'/qsh.rq','w').write(q_shapes)
rc,shapes_out=run(f"java -cp '{cp}' arq.query --data=ontology/population-shapes.ttl --query={tmp}/qsh.rq --results=TSV")
shapes=[l for l in shapes_out.strip().splitlines()[1:] if l.strip()]

# conforms flags
valid_conforms = ('conforms true' in out_valid.lower() or 'conforms' in out_valid.lower() and 'false' not in out_valid.lower())
# better parse
valid_conforms = 'conforms                 true' in out_valid.lower() or 'sh:conforms  true' in out_valid.lower() or ('Conforms' in out_valid and 'False' not in out_valid)
inv_conforms = 'conforms                 true' in out_inv.lower() or 'sh:conforms  true' in out_inv.lower()

summary={
 'timestamp': __import__('datetime').datetime.now().astimezone().isoformat(),
 'shapes_file': 'ontology/population-shapes.ttl',
 'node_shapes': shapes,
 'node_shape_count': len(shapes),
 'data_valid': {
    'files':['ontology/population-administration.ttl','ontology/synthetic-individuals.ttl'],
    'conforms': bool(valid_conforms),
    'violation_count': len(valid_rows),
    'violations': valid_rows,
    'report_text_excerpt': out_valid.strip()[:2000],
    'exit_code': rc_valid
 },
 'data_invalid': {
    'files':['ontology/population-administration.ttl','ontology/fixtures/invalid-document.ttl'],
    'conforms': bool(inv_conforms),
    'violation_count': len(inv_rows),
    'violations': inv_rows,
    'report_text_excerpt': out_inv.strip()[:4000],
    'exit_code': rc_inv
 }
}
open(root+'/docs/bab4/pengujian/ontologi/detail-hasil-validasi.json','w').write(json.dumps(summary,ensure_ascii=False,indent=2))
print('OK')
print('shapes',len(shapes))
print('valid_conforms',summary['data_valid']['conforms'],'violations',len(valid_rows))
print('invalid_conforms',summary['data_invalid']['conforms'],'violations',len(inv_rows))
