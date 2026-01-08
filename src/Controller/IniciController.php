<?php
// indica l'espai de noms on es trobs este controlador dins del porjecte
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class IniciController extends AbstractController
{
    #[Route('/', name: 'inici', methods: ['GET'])] // Defineix la ruta per a la pàgina d'inici
    public function inici(): Response
    {
       return $this->render('inici.html.twig');

       // return new Response('Benvingut/da al web de contactes');
    }



}

//EXEMPLE DE RUTES AMB PARÀMETRES
//Podem afegir valors dinàmics dins la ruta perquè el controlador els reba com a paràmetres:
// Cada mètode defineix la seua ruta relativa i el seu mètode HTTP
// #[Route('/{codi}', name:'fitxa', methods: ['GET'])]
// public function fitxa(int $codi): Response
// {
//     return new Response("Has consultat el contacte amb codi $codi");
// }

///////////_RESULTAT_/////////
// Quan accedim a /contactes/3 el navegador mostrarà: Has consultat el contacte amb codi 3