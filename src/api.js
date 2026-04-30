const express = require('express');
const cors = require('cors'); 

const app = express();
const port = 3001;

app.use(cors()); 

app.use(express.json());

app.post('/chat', (req, res) => {
  const userMessage = req.body.messages[0].content;

  const respuesta = "Respuesta del modelo.";

  res.json({ respuesta });
});

app.options('/chat', cors());

app.listen(port, () => {
  console.log(`Servidor escuchando en http://localhost:${port}`);
});
