@extends('layouts.app')

@section('title', 'Overall Leaderboard - Blue Quest')

@section('content')
    <div class="leaderboard-container">
        <div class="leaderboard mx-auto">
            <div class="leaderboard-title">🏆 Overall Leaderboard</div>
            <div
                style="margin-bottom: 20px; padding: 15px; background: rgba(0, 119, 182, 0.1); border-radius: 10px; text-align: center;">
                <small style="color: #5C677D;">Combined scores from all games</small>
            </div>
            <ul class="leaderboard-list">
                @if(isset($leaders) && $leaders->count() > 0)
                    @foreach($leaders as $i => $leader)
                        <li class="{{ $i === 0 ? 'top' : '' }}">
                            <span class="leaderboard-rank">{{ $i + 1 }}</span>
                            <span class="leaderboard-name">{{ $leader['user_name'] }}</span>
                            <span class="leaderboard-score">{{ $leader['total_score'] }}</span>
                            <div style="margin-top: 8px; font-size: 0.8rem; color: #6b7280;">
                                Q: {{ $leader['quiz_score'] }} | P: {{ $leader['picword_score'] }} | C:
                                {{ $leader['crossword_score'] }}
                            </div>
                        </li>
                    @endforeach
                @else
                    <li style="justify-content: center; color: #6b7280;">
                        No scores on the overall leaderboard yet.
                    </li>
                @endif
            </ul>
        </div>
    </div>
@endsection