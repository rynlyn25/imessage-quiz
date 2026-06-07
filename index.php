<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>iMessage Quiz UI</title>
  <style>
    /* Reset & Base Styles */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #f4f4f8; display: flex; justify-content: center; align-items: center; height: 100vh; }

    /* iPhone Container Simulator */
    .iphone-container { width: 100%; max-width: 400px; height: 800px; max-height: 100vh; background-color: #ffffff; display: flex; flex-direction: column; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-radius: 40px; overflow: hidden; position: relative; border: 8px solid #222; }

    /* Chat Header */
    .chat-header { background-color: #f9f9f9; padding: 15px; border-bottom: 1px solid #ddd; display: flex; align-items: center; text-align: center; justify-content: center; position: relative; z-index: 10; }
    .chat-header .contact-name { font-weight: 600; font-size: 15px; display: flex; flex-direction: column; align-items: center; }
    .chat-header .avatar { width: 40px; height: 40px; background-color: #e5e5ea; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 20px; margin-bottom: 5px; }

    /* Chat Window */
    .chat-window { flex: 1; padding: 20px 15px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; background-color: #ffffff; }
    .timestamp { text-align: center; font-size: 11px; color: #8e8e93; margin: 10px 0; font-weight: 500; }

    /* Message Bubbles */
    .message { max-width: 75%; padding: 10px 16px; font-size: 15px; line-height: 1.3; word-wrap: break-word; animation: fadeIn 0.3s ease-in-out; }
    
    /* Received (Bot) */
    .message.received { background-color: #e5e5ea; color: #000; align-self: flex-start; border-radius: 20px 20px 20px 4px; }
    
    /* Sent (User) */
    .message.sent { background-color: #007aff; color: #fff; align-self: flex-end; border-radius: 20px 20px 4px 20px; }

    /* Typing Indicator */
    .typing-indicator { background-color: #e5e5ea; align-self: flex-start; border-radius: 20px 20px 20px 4px; padding: 12px 16px; display: none; align-items: center; gap: 4px; width: fit-content; }
    .typing-indicator .dot { width: 8px; height: 8px; background-color: #8e8e93; border-radius: 50%; animation: bounce 1.4s infinite ease-in-out both; }
    .typing-indicator .dot:nth-child(1) { animation-delay: -0.32s; }
    .typing-indicator .dot:nth-child(2) { animation-delay: -0.16s; }

    /* Input Area */
    .chat-input-area { padding: 10px 15px; background-color: #f9f9f9; border-top: 1px solid #ddd; display: flex; align-items: center; gap: 10px; padding-bottom: 25px; /* Extra padding for iPhone bottom */ }
    .chat-input-area input { flex: 1; padding: 10px 15px; border-radius: 20px; border: 1px solid #ccc; font-size: 15px; outline: none; transition: border 0.3s; }
    .chat-input-area input:focus { border-color: #007aff; }
    .send-btn { width: 32px; height: 32px; background-color: #007aff; color: white; border: none; border-radius: 50%; font-weight: bold; cursor: pointer; display: flex; justify-content: center; align-items: center; font-size: 16px; transition: opacity 0.2s; }
    .send-btn:active { opacity: 0.7; }

    /* Animations */
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes bounce { 0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1); } }
  </style>
</head>
<body>

  <div class="iphone-container">
    <div class="chat-header">
      <div class="contact-name">
        <div class="avatar">🤖</div>
        Quiz Bot
      </div>
    </div>

    <div class="chat-window" id="chat-window">
      <div class="timestamp">Today 9:41 AM</div>
      <div class="message received">Hey there! Ready for your first question?</div>
      <div class="message received">What is the capital of Japan?</div>
      
      <!-- The typing indicator (hidden by default) -->
      <div class="typing-indicator" id="typing-indicator">
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
      </div>
    </div>

    <div class="chat-input-area">
      <input type="text" id="chat-input" placeholder="iMessage" autocomplete="off" />
      <button class="send-btn" id="send-btn">↑</button>
    </div>
  </div>

  <script>
    const chatWindow = document.getElementById('chat-window');
    const chatInput = document.getElementById('chat-input');
    const sendBtn = document.getElementById('send-btn');
    const typingIndicator = document.getElementById('typing-indicator');

    // Function to scroll to the bottom of the chat
    function scrollToBottom() {
      chatWindow.scrollTop = chatWindow.scrollHeight;
    }

    // Function to add a new message to the DOM
    function appendMessage(text, type) {
      const msgDiv = document.createElement('div');
      msgDiv.classList.add('message', type);
      msgDiv.textContent = text;
      
      // Insert the new message right before the typing indicator
      chatWindow.insertBefore(msgDiv, typingIndicator);
      scrollToBottom();
    }

    // Handle user sending an answer
    function handleSend() {
      const text = chatInput.value.trim();
      if (!text) return;

      // 1. Render User's message
      appendMessage(text, 'sent');
      chatInput.value = '';

      // 2. Show typing indicator
      typingIndicator.style.display = 'flex';
      scrollToBottom();

      // 3. Simulate backend delay (1.5 seconds) then reply
      setTimeout(() => {
        typingIndicator.style.display = 'none';
        
        // Simple logic for the demo
        if(text.toLowerCase() === 'tokyo') {
          appendMessage("Correct! 🎉", 'received');
        } else {
          appendMessage("Not quite. The answer was Tokyo.", 'received');
        }
        
        // Next question
        setTimeout(() => {
          appendMessage("Next question: What is 5 + 7?", 'received');
        }, 500);

      }, 1500);
    }

    // Event Listeners
    sendBtn.addEventListener('click', handleSend);
    chatInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        handleSend();
      }
    });
  </script>

</body>
</html>