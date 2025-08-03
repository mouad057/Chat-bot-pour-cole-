<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $knowledgeBase = [
        "procédure" => "Pour vous inscrire, vous devez remplir le formulaire en ligne sur notre site web, puis nous vous contacterons pour un entretien.",
        "admission" => "Pour vous inscrire, vous devez remplir le formulaire en ligne sur notre site web, puis nous vous contacterons pour un entretien.",
        "documents" => "Vous aurez besoin d'une copie de la pièce d'identité de l'élève, des bulletins scolaires des deux dernières années et d'un certificat de résidence.",
        "inscription" => "Les inscriptions pour la prochaine année scolaire débutent en janvier.",
        "frais" => "Les frais de scolarité varient. Pour la maternelle: 3500 DH/mois. Primaire: 4000 DH/mois. Collège: 4500 DH/mois.",
        "coût" => "Les frais de scolarité varient. Pour la maternelle: 3500 DH/mois. Primaire: 4000 DH/mois. Collège: 4500 DH/mois.",
        "bourse" => "Nous avons un programme de bourses au mérite. Les détails sont disponibles sur notre site web dans la section 'Admissions'.",
        "horaires" => "Les cours se déroulent de 8h00 à 12h00 et de 14h00 à 17h00, du lundi au vendredi.",
        "activités" => "Nous proposons du football, du basketball, du théâtre, de la musique et un club d'informatique.",
        "professeur" => "Vous pouvez prendre rendez-vous avec un professeur en contactant le secrétariat de l'école.",
        "adresse" => "Notre école est située au 123, Boulevard haj fateh, Casablanca.",
        "téléphone" => "Vous pouvez nous joindre au 05 22 12 34 56.",
        "contact" => "Vous pouvez nous joindre par téléphone au 05 22 12 34 56 ou par email à contact@ecole-nd.ma.",
        "bonjour" => "Bonjour ! Comment puis-je vous aider ?",
        "salut" => "Salut ! En quoi puis-je vous être utile ?",
        "merci" => "De rien ! N'hésitez pas si vous avez d'autres questions."
    ];
  
    $defaultResponse = "Je vous remercie pour votre message. Je ne suis pas certain de comprendre votre demande. Pouvez-vous la reformuler ou contacter un agent au 05 22 12 34 56 ?";
    $input = json_decode(file_get_contents('php://input'), true);
    $userMessage = isset($input['message']) ? strtolower(trim($input['message'])) : '';
    $reply = $defaultResponse;
    if (!empty($userMessage)) {
        foreach ($knowledgeBase as $keyword => $response) {
            if (strpos($userMessage, $keyword) !== false) {
                $reply = $response;
                break;
            }
        }
    }
    echo json_encode(['reply' => $reply]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistant Client</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            
            --primary-blue: #2563EB;
            --background-gray: #F3F4F6;
            --container-border: #E5E7EB;
            --text-dark: #1F2937;
            --text-light: #F9FAFB;
            --bot-bubble-bg: #E5E7EB;
        }

        body {
            
            background-color: var(--background-gray);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 20px;
        }

        #chat-container {
            width: 100%;
            max-width: 440px;
            height: 95vh;
            max-height: 800px;
            background: #ffffff;
            border-radius: 16px;
            
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--container-border);
        }
        
        #chat-header {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            border-bottom: 1px solid var(--container-border);
            flex-shrink: 0;
        }
        
        #header-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--primary-blue);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #header-logo svg {
            width: 28px;
            height: 28px;
            fill: #fff;
        }

        #header-info {
            display: flex;
            flex-direction: column;
        }
        #header-title {
            font-size: 1.2em;
            font-weight: 600;
            color: var(--text-dark);
        }
        #header-status {
            font-size: 0.85em;
            color: #6B7280;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        #header-status::before { 
            content: '';
            width: 8px;
            height: 8px;
            background-color: #22C55E; 
            border-radius: 50%;
        }
        
        #chat-messages {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .message {
            padding: 12px 18px;
            border-radius: 18px;
            max-width: 80%;
            line-height: 1.5;
            font-weight: 500;
        }

        .user-message {
            background: var(--primary-blue);
            color: var(--text-light);
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .bot-message {
            background-color: var(--bot-bubble-bg);
            color: var(--text-dark);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
        }

        #chat-input-container {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            border-top: 1px solid var(--container-border);
            background-color: #F9FAFB;
        }

        #user-input {
            flex-grow: 1;
            border: 1px solid var(--container-border);
            background-color: #fff;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 1em;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        #user-input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }

        #send-btn {
            background: var(--primary-blue);
            border: none;
            width: 50px;
            height: 50px;
            min-width: 50px;
            margin-left: 10px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.2s ease;
        }
        #send-btn:hover { opacity: 0.85; }
        #send-btn svg { width: 24px; height: 24px; fill: #fff; }
    </style>
</head>
<body>

    <div id="chat-container">
        <div id="chat-header">
            <div id="header-logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10c.349 0 .691-.023 1.029-.065l.021-.004c.839-.122 1.253-1.077.712-1.748l-1.99-2.527c-.244-.308-.242-.741.003-1.047.011-.013.916-1.018 1.094-1.221.36-.411.317-.999-.098-1.365l-2.001-1.751c-.431-.378-1.082-.323-1.442.12L9.04 14.5c-.833.953-2.222.56-2.222-.647V12c0-2.206 1.794-4 4-4s4 1.794 4 4v.667c0 1.206-.889 1.634-2.222.647l-1.288-1.025c-.36-.288-.896-.288-1.256 0l-1.212.969c-.314.251-.433.681-.292 1.049l1.455 3.793c.118.308.416.514.757.514h.34c.328 0 .633-.162.816-.425l3.221-4.602C18.667 13.56 19 12.825 19 12c0-3.86-3.14-7-7-7z"/></svg>
            </div>
            <div id="header-info">
                <div id="header-title">Assistant Client</div>
                <div id="header-status">En ligne</div>
            </div>
        </div>
        <div id="chat-messages">
            </div>
        <div id="chat-input-container">
            <input type="text" id="user-input" placeholder="Posez votre question...">
            <button id="send-btn" aria-label="Envoyer">
                <svg viewBox="0 0 24 24">
                    <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                </svg>
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const userInput = document.getElementById('user-input');
            const sendBtn = document.getElementById('send-btn');
            const chatMessages = document.getElementById('chat-messages');

            function addMessage(message, sender) {
                const messageDiv = document.createElement('div');
                messageDiv.classList.add('message', `${sender}-message`);
                messageDiv.textContent = message;
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            async function sendMessage() {
                const messageText = userInput.value.trim();
                if (messageText === '') return;
                addMessage(messageText, 'user');
                userInput.value = '';
                try {
                    const response = await fetch('', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ message: messageText })
                    });
                    if (!response.ok) throw new Error('Erreur réseau.');
                    const botReply = await response.json();
                    addMessage(botReply.reply, 'bot');
                } catch (error) {
                    console.error('Erreur:', error);
                    addMessage("Désolé, une erreur de connexion est survenue.", 'bot');
                }
            }

            sendBtn.addEventListener('click', sendMessage);
            userInput.addEventListener('keypress', (event) => {
                if (event.key === 'Enter') sendMessage();
            });
            
            
            setTimeout(() => {
                addMessage("Bonjour, je suis votre assistant virtuel. Comment puis-je vous assister aujourd'hui ?", 'bot');
            }, 500);
        });
    </script>

</body>
</html>