<?php

use Aldhi88\StarterKit\Support\Starter\StarterPaths;
use Illuminate\Support\Facades\View;
use Livewire\LivewireServiceProvider;

// Testbench starts without the installed host's Livewire view macros and package namespace.
app()->register(LivewireServiceProvider::class);
View::addNamespace('starter-shared', StarterPaths::path('resources/views'));
