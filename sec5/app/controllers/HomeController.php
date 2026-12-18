<?php
class HomeController extends Controller {
    public function index(): void {
        $this->render('home/index', ['title' => 'Dispatchteam', 'stats' => (new DispatchModel())->stats()]);
    }
}
