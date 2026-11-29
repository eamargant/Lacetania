/**
 * Configuració de l'aplicació Express: middleware i rutes.
 */

const express = require("express");
const taskRoutes = require("./routes/taskRoutes");

const app = express();

app.use(express.json());

// Totes les rutes de tasques comencen per /api/tasks
app.use("/api/tasks", taskRoutes);

// Qualsevol altra ruta: 404
app.use((req, res) => {
  res.status(404).json({
    estat: "error",
    missatge: `La ruta ${req.method} ${req.originalUrl} no existeix`,
  });
});

// Errors no controlats
app.use((err, req, res, next) => {
  if (err.type === "entity.parse.failed") {
    return res.status(400).json({ estat: "error", missatge: "El JSON del body no és vàlid" });
  }
  console.error(err);
  res.status(500).json({ estat: "error", missatge: "Error intern del servidor" });
});

module.exports = app;
