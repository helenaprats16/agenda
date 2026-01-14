<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use App\Entity\Contacte;
use Doctrine\ORM\EntityManagerInterface;
// Definir una ruta base i nom (prefix) a nivell de controlador
#[Route('/contactes', name: 'contacte_')]
class ContacteController extends AbstractController
{

    private $repositori;

    public function __construct(private EntityManagerInterface $gestor)
    {
        $this->repositori = $this->gestor->getRepository(Contacte::class);
    }

    // A partir d'ací, qualsevol mètode pot utilitzar:
    // → $this->gestor     → per a persistir, modificar o eliminar
    // → $this->repositori → per a fer consultes sobre Contacte


    // Llista de contactes de mostra
    private $contactes = [
        ["codi" => 1, "nom" => "Salvador Sala", 
         "telefon" => "638961244", "email" => "salvasala@simarro.org"],
        ["codi" => 2, "nom" => "Anna Llopis", 
         "telefon" => "669332004", "email" => "annallopis@simarro.org"],
        ["codi" => 3, "nom" => "Marc Sanchis", 
         "telefon" => "962286040", "email" => "marcsanchis@simarro.org"],
        ["codi" => 4, "nom" => "Laura Palop", 
         "telefon" => "663568890", "email" => "laurapalop@simarro.org"],
    ];

    // Métode 1: Mostrar la fitxa d'un contacte pel seu codi
    // Cada mètode defineix la seua ruta relativa i el seu mètode HTTP
    #[Route('/{codi}', name:'fitxa', methods: ['GET'], requirements: ['codi' => '\d+'])]
    public function fitxa(int $codi): Response
    {
        // 1) Buscar el contacte pel codi
        $resultat = array_filter($this->contactes, fn($c) => $c['codi'] === $codi);

        if (!$resultat) {
            // En un cas real, podríem llançar una 404 o mostrar una vista d’error
            return $this->render('contacte/fitxa.html.twig', [
                'contacte' => null,
                'codi' => $codi,
            ]);
        }

        $contacte = array_shift($resultat);

        // 2) Passar dades a la plantilla Twig
        return $this->render('contacte/fitxa.html.twig', [
            'contacte' => $contacte,
            'codi' => $codi,
        ]);
    }




    // És important col·locar el controlador d’inserció abans del de búsqueda, 
    // perquè si no, en accedir a la ruta /contacte/crear, 
    // Symfony podria interpretar "crear" com un paràmetre del controlador de cerca 
    // i executar-lo per error.
    
    
    #[Route('/crear', name: 'crear', methods: ['GET'])]
    public function afegir()
    {
        $contacte = new Contacte();
        $contacte->setNom("Juan Cuesta");
        $contacte->setTelefon("659231544");
        $contacte->setEmail("juan@simarro.org");

        // Indiquem que volem guardar aquest objecte
        $this->gestor->persist($contacte);

        // S’executa la inserció
        $this->gestor->flush();

        return new Response("Contacte " . $contacte->getId() . " guardat.");
    }
    


    #[Route('/{text}', name: 'buscar', methods: ['GET'], requirements: ['text' => '[a-zA-Z]+'])]
    public function buscar(string $text): Response
    {
        // 1) Filtrar pel mètode creat al repositori
        $resultat = $this->repositori->findByName($text);

        // 2) Passar la llista (pot ser buida) a la vista
        return $this->render('contacte/cerca.html.twig', [
            'text' => $text,
            'resultats' => $resultat,
        ]);
    }
}
