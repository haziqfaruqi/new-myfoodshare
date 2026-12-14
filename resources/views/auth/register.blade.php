@extends('layouts.app')

@section('title', 'Register | MyFoodshare')

@section('content')
@include('partials.foodshare-account-header')

<main class="mf-wrap mf-register">
    <h1>Choose your role</h1>
    <div class="mf-register-options">
        <article>
            <h2>Restaurant partner</h2>
            <p>List surplus food for local organisations and manage collection requests.</p>
            <h3>What you’ll need</h3>
            <ul>
                <li>Business licence number</li>
                <li>Cuisine type and restaurant capacity</li>
                <li>Contact person’s details</li>
            </ul>
            <a class="mf-button mf-button-dark" href="{{ route('register.restaurant') }}">Register a restaurant</a>
        </article>
        <article>
            <h2>NGO or recipient</h2>
            <p>Request donations, schedule pickups and receive updates through your portal.</p>
            <h3>What you’ll need</h3>
            <ul>
                <li>Recipient registration number</li>
                <li>Organisation details and serving capacity</li>
                <li>Dietary requirements</li>
            </ul>
            <a class="mf-button mf-button-dark" href="{{ route('register.recipient') }}">Register as a recipient</a>
        </article>
    </div>
</main>
@endsection
