$(document).ready(function() {
  const chatMessages = $('#chat-messages');
  const chatForm = $('#chat-form');
  const userInput = $('#user-input');

  chatForm.submit(function(event) {
    event.preventDefault();
    const userMessage = userInput.val().trim();

    if (userMessage !== '') {
      appendMessage('user', userMessage);
      sendUserMessage(userMessage);
    }

    userInput.val('');
  });

  function appendMessage(sender, content) {
    const messageClass = sender === 'user' ? 'user-message' : 'ai-message';
    const messageHTML = `<div class="${messageClass}">${content}</div>`;
    chatMessages.append(messageHTML);
  }

  function sendUserMessage(message) {
    $.ajax({
      type: 'POST',
      url: 'http://localhost:3002/chat', // Asegúrate de que la URL sea correcta
      contentType: 'application/json',
      data: JSON.stringify({ messages: [{ role: 'user', content: message }] }),
      success: function(response) {
        appendMessage('ai', response.respuesta);
      },
      error: function(error) {
        console.error('Error al enviar mensaje:', error);
      }
    });
  }
});
