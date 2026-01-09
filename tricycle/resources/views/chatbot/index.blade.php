<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChatBot - ElectroShop</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg">
            <!-- Header -->
            <div class="bg-blue-600 text-white p-4 rounded-t-lg">
                <h1 class="text-xl font-bold">🤖 Assistant ElectroShop</h1>
                <p class="text-sm opacity-90">Spécialiste en produits électroniques</p>
            </div>
            
            <!-- Chat Messages -->
            <div id="chatMessages" class="h-96 overflow-y-auto p-4 space-y-4">
                <div class="flex items-start space-x-2">
                    <div class="bg-blue-100 text-blue-800 p-3 rounded-lg max-w-xs">
                        <p>Bonjour ! Je suis votre assistant pour les produits électroniques. Comment puis-je vous aider ?</p>
                    </div>
                </div>
            </div>
            
            <!-- Input Form -->
            <div class="border-t p-4">
                <form id="chatForm" class="flex space-x-2">
                    <input 
                        type="text" 
                        id="messageInput" 
                        placeholder="Tapez votre message..."
                        class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                    <button 
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors"
                    >
                        Envoyer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatForm = document.getElementById('chatForm');
            const messageInput = document.getElementById('messageInput');
            const chatMessages = document.getElementById('chatMessages');
            
            // Configuration CSRF
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            chatForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const message = messageInput.value.trim();
                if (!message) return;
                
                // Ajouter le message de l'utilisateur
                addMessage(message, 'user');
                messageInput.value = '';
                
                // Ajouter un indicateur de frappe
                addTypingIndicator();
                
                try {
                    const response = await fetch('/chatbot/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ message: message })
                    });
                    
                    const data = await response.json();
                    
                    // Supprimer l'indicateur de frappe
                    removeTypingIndicator();
                    
                    // Ajouter la réponse du bot
                    addMessage(data.response, 'bot');
                    
                } catch (error) {
                    removeTypingIndicator();
                    addMessage('Désolé, une erreur est survenue. Veuillez réessayer.', 'bot');
                }
            });
            
            function addMessage(message, sender) {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'flex items-start space-x-2';
                
                if (sender === 'user') {
                    messageDiv.innerHTML = `
                        <div class="flex-1"></div>
                        <div class="bg-blue-600 text-white p-3 rounded-lg max-w-xs">
                            <p>${message}</p>
                        </div>
                    `;
                } else {
                    messageDiv.innerHTML = `
                        <div class="bg-gray-100 text-gray-800 p-3 rounded-lg max-w-xs">
                            <p>${message}</p>
                        </div>
                    `;
                }
                
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
            
            function addTypingIndicator() {
                const typingDiv = document.createElement('div');
                typingDiv.id = 'typing-indicator';
                typingDiv.className = 'flex items-start space-x-2';
                typingDiv.innerHTML = `
                    <div class="bg-gray-100 text-gray-800 p-3 rounded-lg">
                        <p class="text-sm">Assistant tape...</p>
                    </div>
                `;
                chatMessages.appendChild(typingDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
            
            function removeTypingIndicator() {
                const typingIndicator = document.getElementById('typing-indicator');
                if (typingIndicator) {
                    typingIndicator.remove();
                }
            }
        });
    </script>
</body>
</html>
