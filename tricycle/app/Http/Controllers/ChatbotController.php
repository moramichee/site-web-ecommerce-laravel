<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatbotController extends Controller
{
    public function index()
    {
        return view('chatbot.index');
    }

    public function chat(Request $request): JsonResponse
    {
        $message = $request->input('message');
        
        // Logique du chatbot pour produits électroniques
        $response = $this->getElectronicsResponse($message);
        
        return response()->json([
            'response' => $response
        ]);
    }

    private function getElectronicsResponse(string $message): string
    {
        $message = strtolower($message);
        
        // Réponses spécifiques aux produits électroniques
        if (str_contains($message, 'smartphone') || str_contains($message, 'téléphone')) {
            return "Nous avons une large gamme de smartphones ! iPhone, Samsung Galaxy, Xiaomi... Quel est votre budget ?";
        }
        
        if (str_contains($message, 'ordinateur') || str_contains($message, 'pc') || str_contains($message, 'laptop')) {
            return "Nos ordinateurs portables et PC de bureau sont parfaits pour le travail et les jeux. Cherchez-vous quelque chose de spécifique ?";
        }
        
        if (str_contains($message, 'prix') || str_contains($message, 'coût') || str_contains($message, 'budget')) {
            return "Nos prix sont très compétitifs ! Dites-moi quel produit vous intéresse et je vous donnerai plus d'informations.";
        }
        
        if (str_contains($message, 'livraison') || str_contains($message, 'expédition')) {
            return "Nous livrons partout au Maroc ! Livraison gratuite pour les commandes de plus de 500 DH. Délai : 2-5 jours ouvrables.";
        }
        
        if (str_contains($message, 'garantie')) {
            return "Tous nos produits électroniques ont une garantie de 1 à 2 ans selon le fabricant. Service après-vente disponible !";
        }
        
        if (str_contains($message, 'bonjour') || str_contains($message, 'salut') || str_contains($message, 'hello')) {
            return "Bonjour ! Bienvenue sur ElectroShop ! Je suis là pour vous aider avec nos produits électroniques. Que cherchez-vous ?";
        }
        
        if (str_contains($message, 'merci')) {
            return "De rien ! N'hésitez pas si vous avez d'autres questions sur nos produits électroniques !";
        }
        
        // Réponse par défaut
        return "Je suis spécialisé dans les produits électroniques ! Posez-moi des questions sur nos smartphones, ordinateurs, accessoires, prix, livraison ou garanties.";
    }
}
