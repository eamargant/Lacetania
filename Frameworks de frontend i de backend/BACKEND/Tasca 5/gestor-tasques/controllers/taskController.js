/**
 * Taskcontroller: funcions que s'executen per a cada ruta de l'API.
 */

const Task = require("../models/Task");

/**
 * Respon amb l'error adequat:
 * - ValidationError: falta un camp obligatori o un valor no és vàlid → 400
 * - CastError: l'ID no té el format d'un ObjectId de MongoDB → 400
 * - Qualsevol altre error → 500
 */
function gestionarError(res, error) {
  if (error.name === "ValidationError") {
    return res.status(400).json({ estat: "error", missatge: error.message });
  }
  if (error.name === "CastError") {
    return res.status(400).json({ estat: "error", missatge: `El valor '${error.value}' no és vàlid per al camp ${error.path}` });
  }
  console.error(error);
  res.status(500).json({ estat: "error", missatge: "Error intern del servidor" });
}

// POST /api/tasks → crea una tasca nova
async function createTask(req, res) {
  try {
    const task = new Task(req.body);
    task.finished_at = task.completed ? new Date() : null;
    await task.save();
    res.status(201).json({ estat: "success", data: task });
  } catch (error) {
    gestionarError(res, error);
  }
}

// GET /api/tasks → retorna totes les tasques (les més noves primer)
async function getTasks(req, res) {
  try {
    const tasks = await Task.find().sort({ createdAt: -1 });
    res.status(200).json({ estat: "success", total: tasks.length, data: tasks });
  } catch (error) {
    gestionarError(res, error);
  }
}

// GET /api/tasks/:id → retorna una tasca pel seu ID
async function getTask(req, res) {
  try {
    const task = await Task.findById(req.params.id);
    if (!task) {
      return res.status(404).json({ estat: "error", missatge: "Tasca no trobada" });
    }
    res.status(200).json({ estat: "success", data: task });
  } catch (error) {
    gestionarError(res, error);
  }
}

// PUT /api/tasks/:id → modifica qualsevol camp d'una tasca
async function updateTask(req, res) {
  try {
    const task = await Task.findById(req.params.id);
    if (!task) {
      return res.status(404).json({ estat: "error", missatge: "Tasca no trobada" });
    }

    const { _id, createdAt, updatedAt, finished_at, ...canvis } = req.body;

    const estavaCompletada = task.completed;
    task.set(canvis);

    if (task.completed && !estavaCompletada) {
      task.finished_at = new Date();
    } else if (!task.completed) {
      task.finished_at = null;
    }

    await task.save();
    res.status(200).json({ estat: "success", data: task });
  } catch (error) {
    gestionarError(res, error);
  }
}

// DELETE /api/tasks/:id → elimina una tasca
async function deleteTask(req, res) {
  try {
    const task = await Task.findByIdAndDelete(req.params.id);
    if (!task) {
      return res.status(404).json({ estat: "error", missatge: "Tasca no trobada" });
    }
    res.status(200).json({ estat: "success", missatge: "Tasca eliminada", data: task });
  } catch (error) {
    gestionarError(res, error);
  }
}

module.exports = { createTask, getTasks, getTask, updateTask, deleteTask };
