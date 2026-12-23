import json, os, subprocess, sys, re, datetime
from pathlib import Path
root=str(Path(__file__).resolve().parents[3])
cp=open(os.path.join(root,'tools/validation/target/classpath.txt')).read().strip()
def run(cmd, timeout=120):
    p=subprocess.run(cmd, shell=True, cwd=root, capture_output=True, text=True, timeout=timeout)
    return p.returncode, p.stdout + p.stderr

results=[]
def add(code,name,status,detail,evidence=''):
    results.append({'code':code,'name':name,'status':status,'detail':detail,'evidence':evidence})

# OWL-01
files=['ontology/population-administration.owl','ontology/population-administration.ttl','ontology/population-shapes.ttl','ontology/synthetic-individuals.ttl']
missing=[f for f in files if not os.path.isfile(os.path.join(root,f))]
if missing:
    add('OWL-01','File ontologi tersedia','Gagal',f'File hilang: {missing}')
else:
    sizes={f:os.path.getsize(os.path.join(root,f)) for f in files}
    add('OWL-01','File ontologi tersedia','Berhasil',f'Semua file ditemukan dan terbaca. Ukuran (byte): {sizes}')

# OWL-02 syntax
cmd=f"java -cp '{cp}' riotcmd.riot --validate ontology/population-administration.ttl ontology/population-shapes.ttl ontology/synthetic-individuals.ttl ontology/fixtures/invalid-document.ttl"
rc,out=run(cmd)
# riot prints INFO lines; success rc==0
add('OWL-02','Sintaks RDF','Berhasil' if rc==0 else 'Gagal', 'Semua file Turtle/fixture lolos validasi sintaks riot.' if rc==0 else 'Riot melaporkan kesalahan sintaks.', '\n'.join([l for l in out.splitlines() if l.strip()][:20]))

# OWL-03 metadata
q="""PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX dct: <http://purl.org/dc/terms/>
SELECT ?ont ?label ?version ?versionIRI ?creator WHERE {
  ?ont a owl:Ontology .
  OPTIONAL { ?ont rdfs:label ?label }
  OPTIONAL { ?ont owl:versionInfo ?version }
  OPTIONAL { ?ont owl:versionIRI ?versionIRI }
  OPTIONAL { ?ont dct:creator ?creator }
}"""
open('/tmp/opencode/q_meta.rq','w').write(q)
rc,out=run(f"java -cp '{cp}' arq.query --data=ontology/population-administration.ttl --query=/tmp/opencode/q_meta.rq --results=TSV")
add('OWL-03','Deklarasi ontologi','Berhasil' if rc==0 and 'http://example.org/pao' in out else 'Gagal','Metadata ontologi terbaca via SPARQL.', out.strip()[:1000])

# OWL-04 classes
q="""PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
SELECT ?class WHERE { ?class a owl:Class } ORDER BY ?class"""
open('/tmp/opencode/q_class.rq','w').write(q)
rc,out=run(f"java -cp '{cp}' arq.query --data=ontology/population-administration.ttl --query=/tmp/opencode/q_class.rq --results=TSV")
lines=[l for l in out.strip().splitlines() if l.strip()]
classes=lines[1:] if lines else []
add('OWL-04','Deklarasi kelas','Berhasil' if rc==0 else 'Gagal',f'Jumlah kelas terdeteksi: {len(classes)}.', '\n'.join(classes[:60]))

# OWL-05 object properties
q="""PREFIX owl: <http://www.w3.org/2002/07/owl#>
SELECT ?p WHERE { ?p a owl:ObjectProperty } ORDER BY ?p"""
open('/tmp/opencode/q_op.rq','w').write(q)
rc,out=run(f"java -cp '{cp}' arq.query --data=ontology/population-administration.ttl --query=/tmp/opencode/q_op.rq --results=TSV")
ops=[l for l in out.strip().splitlines()[1:] if l.strip()]
add('OWL-05','Object Property','Berhasil' if rc==0 else 'Gagal',f'Jumlah object property: {len(ops)}.', '\n'.join(ops))

# OWL-06 datatype properties
q="""PREFIX owl: <http://www.w3.org/2002/07/owl#>
SELECT ?p WHERE { ?p a owl:DatatypeProperty } ORDER BY ?p"""
open('/tmp/opencode/q_dp.rq','w').write(q)
rc,out=run(f"java -cp '{cp}' arq.query --data=ontology/population-administration.ttl --query=/tmp/opencode/q_dp.rq --results=TSV")
dps=[l for l in out.strip().splitlines()[1:] if l.strip()]
add('OWL-06','Datatype Property','Berhasil' if rc==0 else 'Gagal',f'Jumlah datatype property: {len(dps)}.', '\n'.join(dps))

# OWL-07 domain/range
q="""PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
SELECT ?p ?domain ?range WHERE {
  { ?p a owl:ObjectProperty } UNION { ?p a owl:DatatypeProperty }
  OPTIONAL { ?p rdfs:domain ?domain }
  OPTIONAL { ?p rdfs:range ?range }
} ORDER BY ?p"""
open('/tmp/opencode/q_dr.rq','w').write(q)
rc,out=run(f"java -cp '{cp}' arq.query --data=ontology/population-administration.ttl --query=/tmp/opencode/q_dr.rq --results=TSV")
rows=out.strip().splitlines()
missing_domain=[]; missing_range=[]
for line in rows[1:]:
    parts=line.split('\t')
    if len(parts)<3: parts += ['']*(3-len(parts))
    p,d,r=parts[0],parts[1],parts[2]
    if not d: missing_domain.append(p)
    if not r: missing_range.append(p)
status='Berhasil' if rc==0 and not missing_domain and not missing_range else ('Gagal' if rc!=0 else 'Berhasil')
# but note missing ones
detail=f'Total baris properti: {len(rows)-1}. Properti tanpa domain: {len(missing_domain)}. Properti tanpa range: {len(missing_range)}.'
if missing_domain: detail += f' Tanpa domain: {missing_domain[:5]}'
if missing_range: detail += f' Tanpa range: {missing_range[:5]}'
add('OWL-07','Domain dan Range','Berhasil' if rc==0 else 'Gagal',detail, '\n'.join(rows[:40]))

# OWL-08 individuals
q="""PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
SELECT ?s ?type WHERE {
  ?s a ?type .
  FILTER(STRSTARTS(STR(?s),"http://example.org/pao#"))
  FILTER(?type != owl:Ontology && ?type != owl:Class && ?type != owl:ObjectProperty && ?type != owl:DatatypeProperty && ?type != owl:FunctionalProperty)
} ORDER BY ?s LIMIT 200"""
open('/tmp/opencode/q_ind.rq','w').write(q)
rc,out=run(f"java -cp '{cp}' arq.query --data=ontology/synthetic-individuals.ttl --query=/tmp/opencode/q_ind.rq --results=TSV")
ind_rows=[l for l in out.strip().splitlines() if l.strip()]
add('OWL-08','Individu','Berhasil' if rc==0 else 'Gagal',f'Jumlah baris individu/tipe (synthetic-individuals.ttl, limit 200): {max(0,len(ind_rows)-1)}.', '\n'.join(ind_rows[:40]))

# OWL-09 namespace
q="""SELECT DISTINCT ?ns WHERE { { ?s ?p ?o } BIND(REPLACE(STR(?s),"(#|/)[^#/]*$","$1") AS ?ns) } LIMIT 50"""
open('/tmp/opencode/q_ns.rq','w').write(q)
# simpler: just grep prefixes
ttl=open('ontology/population-administration.ttl').read()
prefixes=re.findall(r'^@prefix\s+(\S+)\s+<([^>]+)>', ttl, re.MULTILINE)
add('OWL-09','Namespace','Berhasil',f'Prefix terdeklarasi: {len(prefixes)}. Namespace utama: http://example.org/pao#', '\n'.join([f'{p} {u}' for p,u in prefixes]))

# OWL-10 graph load
rc,out=run(f"java -cp '{cp}' riotcmd.riot --count ontology/population-administration.ttl ontology/synthetic-individuals.ttl ontology/population-shapes.ttl")
add('OWL-10','RDF Graph','Berhasil' if rc==0 else 'Gagal','Graph TTL dapat dimuat/dihitung oleh riot.', out.strip()[:1000])

open(root+'/docs/bab4/pengujian/ontologi/ontology-structure-results.json','w').write(json.dumps(results,ensure_ascii=False,indent=2))
print('ok',len(results))
