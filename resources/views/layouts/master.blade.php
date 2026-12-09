{{--
    Master layout (Soal 4): dipakai lewat @extends('layouts.master')
    dengan @section('header') dan @section('content').
    Tampilan & navigasi tetap memakai layout bawaan Breeze (x-app-layout).
--}}
<x-app-layout>
    <x-slot name="header">
        @yield('header')
    </x-slot>

    @yield('content')
</x-app-layout>
