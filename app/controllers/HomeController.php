<?php
class HomeController
{
    public function index(): void
    {
        view('home/index', [
            'schools' => School::all(),
            'events' => Event::search(),
        ]);
    }
}
