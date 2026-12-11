import java.io.File;
import java.util.HashSet;
import java.util.Set;

import org.semanticweb.HermiT.Configuration;
import org.semanticweb.HermiT.Reasoner;
import org.semanticweb.owlapi.apibinding.OWLManager;
import org.semanticweb.owlapi.model.IRI;
import org.semanticweb.owlapi.model.OWLAxiom;
import org.semanticweb.owlapi.model.OWLClass;
import org.semanticweb.owlapi.model.OWLDataFactory;
import org.semanticweb.owlapi.model.OWLOntology;
import org.semanticweb.owlapi.model.OWLOntologyManager;
import org.semanticweb.owlapi.reasoner.InferenceType;
import org.semanticweb.owlapi.reasoner.Node;
import org.semanticweb.owlapi.reasoner.NodeSet;
import org.semanticweb.owlapi.reasoner.OWLReasoner;

/**
 * Minimal HermiT driver for the PAO ontology.
 *
 * Usage:
 *   CheckOntology <ontology.owl> <individuals.owl> [classIRI] [individualIRI]
 *
 * Loads the TBox and ABox into one in-memory ontology, checks consistency and
 * unsatisfiable classes, then prints inferred superclasses of the given class
 * and inferred types of the given individual.
 */
public final class CheckOntology {

    public static void main(String[] args) throws Exception {
        if (args.length < 2) {
            System.err.println("Usage: CheckOntology <ontology.owl> <individuals.owl> [classIRI] [individualIRI]");
            System.exit(2);
        }

        OWLOntologyManager manager = OWLManager.createOWLOntologyManager();
        OWLOntology ontology = manager.loadOntologyFromOntologyDocument(new File(args[0]));
        OWLOntology data = manager.loadOntologyFromOntologyDocument(new File(args[1]));

        OWLOntology merged = manager.createOntology(IRI.create("urn:pao:merged"));
        Set<OWLAxiom> axioms = new HashSet<>();
        axioms.addAll(ontology.getAxioms());
        axioms.addAll(data.getAxioms());
        manager.addAxioms(merged, axioms);

        Configuration configuration = new Configuration();
        configuration.ignoreUnsupportedDatatypes = true;
        OWLReasoner reasoner = new Reasoner(configuration, merged);
        OWLDataFactory df = manager.getOWLDataFactory();

        boolean consistent = reasoner.isConsistent();
        System.out.println("Consistent: " + consistent);

        Set<OWLClass> unsatisfiable = reasoner.getUnsatisfiableClasses().getEntitiesMinusBottom();
        System.out.println("Unsatisfiable classes: " + unsatisfiable.size());
        for (OWLClass cls : unsatisfiable) {
            System.out.println("  - " + cls.getIRI());
        }

        reasoner.precomputeInferences(InferenceType.CLASS_HIERARCHY);

        if (args.length >= 3) {
            OWLClass cls = df.getOWLClass(IRI.create(args[2]));
            System.out.println("Superclasses of <" + args[2] + ">:");
            NodeSet<OWLClass> superClasses = reasoner.getSuperClasses(cls, false);
            for (Node<OWLClass> node : superClasses) {
                for (OWLClass sup : node.getEntities()) {
                    System.out.println("  - " + sup.getIRI());
                }
            }
        }

        if (args.length >= 4) {
            System.out.println("Types of <" + args[3] + ">:");
            NodeSet<OWLClass> types = reasoner.getTypes(df.getOWLNamedIndividual(IRI.create(args[3])), false);
            for (Node<OWLClass> node : types) {
                for (OWLClass type : node.getEntities()) {
                    System.out.println("  - " + type.getIRI());
                }
            }
        }

        reasoner.dispose();

        if (!consistent || !unsatisfiable.isEmpty()) {
            System.exit(1);
        }
    }
}
