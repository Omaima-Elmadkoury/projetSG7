<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProduitRepository;
 use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Produit;


final class Controller extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(ProduitRepository $ProduitRepository)
    {  $produits=$ProduitRepository->findAll();
        
        return $this->render('home.html.twig', ["produits" => $produits]);
    }

    #[Route('/gennumber', name: 'app_gennumber')]
    public function nombre(): Response
    {
        $nb = random_int(1, 100);
        return new Response("le numero chanceux est :$nb");
    }

     #[Route('/ajout',name: 'app_ajout')]
   public function ajout()
    {       
        return $this->render('ajout.html.twig');
    }
    #[Route('/ajoutProduit', name: 'app_ajoutProduit')]
    public function ajoutProduit(EntityManagerInterface $entityManager, Request $request)    {
        $nom = $request->request->get("nom");
        $description = $request->request->get("description");
        $qte = $request->request->get("qte");
        $prix = $request->request->get("prix");

        $produit = new Produit();
        $produit->setNom($nom);
        $produit->setDescription($description);
        $produit->setQte($qte);
        $produit->setPrix($prix);

        $entityManager->persist($produit);
        $entityManager->flush();

        return $this->redirectToRoute('app_home');
    }

     #[Route('/modifier/{id}', name: 'app_modifier')] 
         public function modifier(int $id, ProduitRepository $produitRepository) 
             {  
                       $produit = $produitRepository->find($id); 
              return $this->render('modifier.html.twig', ["produit" => $produit]);
          } 
          #[Route('/modifierProduit', name: 'app_modifierProduit')]
           public function modifierProduit(EntityManagerInterface $entityManager, Request $request)   
             {    
            $id = $request->request->get("id");
        $produit = $entityManager->getRepository(Produit::class)->find($id); 
             $nom = $request->request->get("nom");  
          $description = $request->request->get("description"); 
            $qte = $request->request->get("quantite"); 
             $prix = $request->request->get("prix"); 
             $produit->setNom($nom); 
          $produit->setDescription($description); 
                $produit->setQte((int)$qte);    
               $produit->setPrix((float)$prix);   
          $entityManager->flush();    
         return $this->redirect('/home');


               } 
#[Route('/supprimer/{id}', name: 'app_supprimer')]
 public function supprimer(int $id, EntityManagerInterface $entityManager) 
{ 
    $produit = $entityManager->getRepository(Produit::class)->find($id);
 $entityManager->remove($produit); $entityManager->flush(); 
return $this->redirect('/home');  
} 



}

 
