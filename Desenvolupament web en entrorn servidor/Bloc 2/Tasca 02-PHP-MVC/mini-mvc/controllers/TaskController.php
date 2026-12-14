<?php

declare(strict_types=1);

require_once __DIR__ . '/Controller.php';

/**
 * Controlador de les tasques: operacions CRUD.
 *
 * Fa servir el model Tasca per a les dades, el Validator per validar
 * formularis i paràmetres de ruta, i FlashMessages per donar feedback.
 */
class TaskController extends Controller
{
    private Tasca $model;

    public function __construct()
    {
        $this->model = new Tasca();
    }

    public function index(): void
    {
        $this->render('tasques/index', [
            'title'   => 'Llistat de tasques',
            'active'  => 'tasques',
            'tasques' => $this->model->getAll(),
            'total'   => $this->model->count(),
        ]);
    }

    /**
     * GET /tasques/create — Formulari de creació.
     */
    public function create(): void
    {
        $old = FlashMessages::pullOld();
        $this->render('tasques/create', [
            'title'  => 'Nova tasca',
            'active' => 'create',
            'nom'    => $old['input']['nom'] ?? '',
            'error'  => $old['errors']['nom'] ?? null,
        ]);
    }

    /**
     * POST /tasques — Processa la creació d'una tasca.
     */
    public function store(): void
    {
        $nom   = trim((string) ($_POST['nom'] ?? ''));
        $error = Validator::nom($nom);

        if ($error !== null) {
            FlashMessages::error('Revisa el formulari: hi ha errors de validació.');
            FlashMessages::setOld(['nom' => $nom], ['nom' => $error]);
            $this->redirect('/tasques/create');
        }

        try {
            $this->model->create($nom);
            FlashMessages::success("Tasca «{$nom}» creada correctament.");
        } catch (PDOException $e) {
            FlashMessages::error('No s\'ha pogut crear la tasca. Torna-ho a provar.');
            FlashMessages::setOld(['nom' => $nom]);
            $this->redirect('/tasques/create');
        }

        $this->redirect('/tasques');
    }

    /**
     * GET /tasques/{id}/edit — Formulari d'edició.
     */
    public function edit(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) {
            return;
        }

        $old = FlashMessages::pullOld();
        $this->render('tasques/edit', [
            'title'  => 'Editar tasca',
            'active' => 'tasques',
            'tasca'  => $tasca,
            'nom'    => $old['input']['nom'] ?? $tasca['nom'],
            'error'  => $old['errors']['nom'] ?? null,
        ]);
    }

    /**
     * POST /tasques/{id} — Processa l'actualització d'una tasca.
     */
    public function update(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) {
            return;
        }

        $nom   = trim((string) ($_POST['nom'] ?? ''));
        $error = Validator::nom($nom);
        $editPath = '/tasques/' . $tasca['id'] . '/edit';

        if ($error !== null) {
            FlashMessages::error('Revisa el formulari: hi ha errors de validació.');
            FlashMessages::setOld(['nom' => $nom], ['nom' => $error]);
            $this->redirect($editPath);
        }

        try {
            $this->model->update((int) $tasca['id'], $nom);
            FlashMessages::success("Tasca #{$tasca['id']} actualitzada correctament.");
        } catch (PDOException $e) {
            FlashMessages::error('No s\'ha pogut actualitzar la tasca. Torna-ho a provar.');
            FlashMessages::setOld(['nom' => $nom]);
            $this->redirect($editPath);
        }

        $this->redirect('/tasques');
    }

    /**
     * POST /tasques/{id}/delete — Elimina una tasca.
     */
    public function destroy(string $id): void
    {
        $tasca = $this->findOr404($id);
        if ($tasca === null) {
            return;
        }

        try {
            $this->model->delete((int) $tasca['id']);
            FlashMessages::success("Tasca «{$tasca['nom']}» eliminada.");
        } catch (PDOException $e) {
            FlashMessages::error('No s\'ha pogut eliminar la tasca. Torna-ho a provar.');
        }

        $this->redirect('/tasques');
    }

    /**
     * Valida l'id de la ruta i busca la tasca. Si l'id no és un enter positiu
     * o la tasca no existeix, mostra la pàgina 404 i retorna null.
     *
     * @return array{id:int, nom:string}|null
     */
    private function findOr404(string $rawId): ?array
    {
        $id    = Validator::id($rawId);
        $tasca = $id !== null ? $this->model->find($id) : null;

        if ($tasca === null) {
            Router::notFound();
        }
        return $tasca;
    }
}
