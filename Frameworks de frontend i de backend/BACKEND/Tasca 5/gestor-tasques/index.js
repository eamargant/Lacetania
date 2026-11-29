/**
 * Punt d'entrada: carrega les variables d'entorn, connecta amb MongoDB
 * i arrenca el servidor.
 */

require("dotenv").config();
const mongoose = require("mongoose");
const app = require("./app");

const PORT = process.env.PORT || 3000;
const MONGO_URI = process.env.MONGO_URI;

mongoose
  .connect(MONGO_URI)
  .then(() => {
    console.log("Connectat a MongoDB");
    app.listen(PORT, () => {
      console.log(`Servidor escoltant a http://localhost:${PORT}`);
    });
  })
  .catch((error) => {
    console.error("Error en connectar amb MongoDB:", error.message);
    process.exit(1);
  });
