<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Core\View;
use App\Services\DataStore;
use App\Services\Translator;

final class PageController
{
    public function __construct(
        private DataStore $store,
        private Translator $t,
        private View $view
    ) {}

    public function home(): void
    {
        Response::html($this->view->render('pages/home', [
            'activePage' => 'home',
            'pageTitle'  => $this->t->str('meta.home_title'),
            'metaDesc'   => $this->t->str('meta.home_desc'),
        ]));
    }

    public function rules(): void
    {
        Response::html($this->view->render('pages/rules', [
            'activePage' => 'rules',
            'pageTitle'  => $this->t->str('meta.rules_title'),
            'metaDesc'   => $this->t->str('meta.rules_desc'),
        ]));
    }

    public function rulesAnarchy(): void
    {
        $rules = $this->store->get('rules');
        Response::html($this->view->render('pages/rules-mode', [
            'activePage' => 'rules',
            'mode'       => 'anarchy',
            'ruleData'   => $rules['anarchy'] ?? [],
            'pageTitle'  => $this->t->str('meta.rules_anarchy_title'),
            'metaDesc'   => $this->t->str('meta.rules_anarchy_desc'),
        ]));
    }

    public function rulesVanilla(): void
    {
        $rules = $this->store->get('rules');
        Response::html($this->view->render('pages/rules-mode', [
            'activePage' => 'rules',
            'mode'       => 'vanilla',
            'ruleData'   => $rules['vanilla'] ?? [],
            'pageTitle'  => $this->t->str('meta.rules_vanilla_title'),
            'metaDesc'   => $this->t->str('meta.rules_vanilla_desc'),
        ]));
    }

    public function donate(): void
    {
        Response::html($this->view->render('pages/donate', [
            'activePage' => 'donate',
            'ranks'      => $this->store->get('ranks'),
            'pageTitle'  => $this->t->str('meta.donate_title'),
            'metaDesc'   => $this->t->str('meta.donate_desc'),
        ]));
    }

    public function vote(): void
    {
        Response::html($this->view->render('pages/vote', [
            'activePage' => 'vote',
            'votes'      => $this->store->get('votes'),
            'pageTitle'  => $this->t->str('meta.vote_title'),
            'metaDesc'   => $this->t->str('meta.vote_desc'),
        ]));
    }

    public function links(): void
    {
        Response::html($this->view->render('pages/links', [
            'activePage' => 'links',
            'pageTitle'  => $this->t->str('meta.links_title'),
            'metaDesc'   => $this->t->str('meta.links_desc'),
        ]));
    }

    public function help(): void
    {
        Response::html($this->view->render('pages/help', [
            'activePage' => 'help',
            'faq'        => $this->store->get('faq'),
            'pageTitle'  => $this->t->str('meta.help_title'),
            'metaDesc'   => $this->t->str('meta.help_desc'),
        ]));
    }

    public function privacy(): void
    {
        $legal = $this->store->get('legal');
        Response::html($this->view->render('pages/legal', [
            'activePage' => '',
            'doc'        => $legal['privacy'] ?? [],
            'pageTitle'  => $this->t->str('meta.privacy_title'),
            'metaDesc'   => $this->t->str('meta.privacy_desc'),
        ]));
    }

    public function terms(): void
    {
        $legal = $this->store->get('legal');
        Response::html($this->view->render('pages/legal', [
            'activePage' => '',
            'doc'        => $legal['terms'] ?? [],
            'pageTitle'  => $this->t->str('meta.terms_title'),
            'metaDesc'   => $this->t->str('meta.terms_desc'),
        ]));
    }

    public function notFound(): void
    {
        Response::html($this->view->render('pages/404', ['pageTitle' => '404 — KindRed'], null), 404);
    }
}
