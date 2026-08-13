@extends('admin.admin')

@section('content')
    <h1>Edit Quiz: {{ $quiz->name }}</h1>

    @if(session('status'))
        <div style="color:green">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.quiz.update', $quiz->id) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Name</label>
            <input name="name" value="{{ old('name', $quiz->name) }}" />
        </div>
        <div>
            <label>Slug</label>
            <input name="slug" value="{{ old('slug', $quiz->slug) }}" />
        </div>
        <div>
            <label>Description</label>
            <textarea name="description">{{ old('description', $quiz->description) }}</textarea>
        </div>
        <button type="submit">Save Quiz</button>
    </form>

    <hr />

    <h2>Questions (Easy)</h2>
    <div>
        @if(isset($questions) && $questions->count())
            @foreach($questions as $q)
                <div style="border:1px solid #ddd;padding:8px;margin-bottom:8px;">
                    <div><strong>Q:</strong> {{ $q->text }}</div>
                    <ul>
                        @foreach($q->options as $opt)
                            <li>{{ $opt->text }} @if($opt->is_correct) <strong>(correct)</strong> @endif</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @else
            <div>No questions yet.</div>
        @endif
    </div>

    <hr />
    <h3>Add Question</h3>
    <form method="POST" action="{{ route('admin.question.store') }}">
        @csrf
        <input type="hidden" name="quiz_id" value="{{ $quiz->id }}" />
        <div>
            <textarea name="text" placeholder="Question text"></textarea>
        </div>
        <div>
            <input name="difficulty" type="number" value="1" min="1" max="5" />
            <input name="points" type="number" value="0" />
        </div>
        <div id="options">
            <div><input name="options[0][text]" placeholder="Option 1" /> <label><input type="checkbox"
                        name="options[0][is_correct]" /> correct</label></div>
            <div><input name="options[1][text]" placeholder="Option 2" /> <label><input type="checkbox"
                        name="options[1][is_correct]" /> correct</label></div>
        </div>
        <button type="button" onclick="addOptionField()">Add option</button>
        <button type="submit">Create Question</button>
    </form>

    <script>
        function addOptionField() {
            const idx = document.querySelectorAll('#options > div').length;
            const div = document.createElement('div');
            div.innerHTML = `<input name="options[${idx}][text]" placeholder="Option ${idx + 1}" /> <label><input type="checkbox" name="options[${idx}][is_correct]" /> correct</label>`;
            document.getElementById('options').appendChild(div);
        }
    </script>

@endsection