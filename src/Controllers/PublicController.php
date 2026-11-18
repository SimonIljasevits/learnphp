<?php

namespace App\Controllers;

use App\DB;
use App\Models\Post;
use App\Models\User;

class PublicController
{
    public function index()
    {
        $title = 'World';
        $posts = Post::where('category', 'world');
        dump($posts);
        view('index', compact('title', 'posts'));
    }

    public function us()
    {
        $title = 'U.S';
        $posts = Post::where('category', 'us');
        view('us', compact('title', 'posts'));
    }

    public function tech()
    {
        $title = 'Technology';
        $posts = [
            (object) [
                'title' => 'New ARM Laptops Push Battery Life Past 20 Hours',
                'created_at' => 'November 18, 2026',
                'author' => 'Simon',
                'body' => 'Recent efficiency improvements in mobile processors are making all-day battery life standard even under heavy developer workloads.',
            ],
            (object) [
                'title' => 'PHP 8.4 Brings Cleaner Syntax and Better Performance',
                'created_at' => 'November 15, 2026',
                'author' => 'Simon',
                'body' => 'Property hooks, asymmetric visibility, and new array functions continue to make PHP a solid choice for web applications.',
            ],
        ];
        view('tech', compact('title', 'posts'));
    }

    public function test() {
        $db = new DB();
    }

    public function form() {
        
        view('form');
    }

    public function answer(){
        dump($_GET, $_POST);
    }
}
