@extends('admin.admin')

@section('content')
    <style>
        .game-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: flex-start;
            margin-top: 20px;
        }

        .game-card {
            width: 220px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .game-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .game-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .game-title {
            padding: 12px;
            font-weight: 600;
            color: #333;
            background: #fafafa;
            border-top: 1px solid #eee;
            transition: background 0.3s ease;
        }

        .game-card:hover .game-title {
            background: #f0f0f0;
        }

        .game-container a {
            text-decoration: none;
            color: #333;

        }
    </style>

    <h1>Game List</h1>

    <div class="game-container">
        <div class="game-card">
            <a href="{{ route('admin.quiz') }}" class="{{ request()->routeIs('admin.quiz') ? 'active' : '' }}"><img
                    src="{{ asset('images/effects/butuan.jpg') }}" alt="Quiz Game">

                <div class="game-title">Quiz Game</div>
            </a>
        </div>

        <div class="game-card">
            <a href="{{ route('admin.picword') }}" class="{{ request()->routeIs('admin.picword') ? 'active' : '' }}"><img
                    src="{{ asset('images/effects/butuan.jpg') }}" alt="picword Game">

                <div class="game-title">4pic 1word Game</div>
            </a>
        </div>

        <div class="game-card">
            <a href="{{ route('admin.crossword') }}"
                class="{{ request()->routeIs('admin.crossword') ? 'active' : '' }}"><img
                    src="{{ asset('images/effects/butuan.jpg') }}" alt="crossword Game">

                <div class="game-title">Cross Word Game</div>
            </a>
        </div>
    </div>
@endsection