@extends('layouts.admin')

@section('title', 'Admin Dashboard - Blue Quest')

@section('content')
    <div id="app">
        <!-- Dashboard Section -->
        <section id="dashboard" class="section active">
            <h1 class="page-title">Dashboard Overview</h1>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Total Players</span>
                        <div class="stat-icon blue">👥</div>
                    </div>
                    <div class="stat-value">@{{ statistics.total_users || 0 }}</div>
                    <div class="stat-change positive">Real-time data</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Active Players</span>
                        <div class="stat-icon blue">⚡</div>
                    </div>
                    <div class="stat-value">@{{ statistics.active_users || 0 }}</div>
                    <div class="stat-change positive">Players with game activity</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Most Played Game</span>
                        <div class="stat-icon orange">🎮</div>
                    </div>
                    <div class="stat-value">@{{ statistics.most_played_game || 'None' }}</div>
                    <div class="stat-change positive">@{{ getGamePlayCount(statistics.most_played_game) }} plays</div>
                </div>


            </div>

            <!-- Chart Card -->
            <div class="chart-card">
                <h3 class="chart-header">New Users Per Day (Last 30 Days)</h3>
                <div class="simple-chart">
                    <template v-for="(day, index) in chartData" :key="index">
                        <div class="chart-bar" :style="`height: ${day.percentage}%`">
                            <span class="chart-label">@{{ day.label }}</span>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- Users Section -->
        <section id="users" class="section">
            <h1 class="page-title">User Management</h1>

            <div class="table-card">
                <div class="table-header">
                    <h3 class="table-title">All Registered Users</h3>
                    <input type="text" class="search-box" v-model="userSearch" @input="searchUsers"
                        placeholder="Search users...">
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Registration Date</th>
                            <th>Game Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in filteredUsers" :key="user.id">
                            <td>@{{ user.id }}</td>
                            <td>@{{ user.username }}</td>
                            <td>@{{ user.email }}</td>
                            <td>@{{ user.created_at }}</td>
                            <td>@{{ user.total_score }}</td>
                        </tr>
                        <tr v-if="filteredUsers.length === 0">
                            <td colspan="6" style="text-align: center; padding: 20px; color: #6b7280;">
                                No users found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Leaderboard Section -->
        <section id="leaderboard" class="section">
            <h1 class="page-title">Leaderboard Rankings</h1>

            <!-- Tabs for different games -->
            <div class="tabs">
                <button class="tab" :class="{ active: activeLeaderboardTab === 'quiz' }"
                    @click="activeLeaderboardTab = 'quiz'">Quiz Game</button>
                <button class="tab" :class="{ active: activeLeaderboardTab === '4pic' }"
                    @click="activeLeaderboardTab = '4pic'">4 Pics 1 Word</button>
                <button class="tab" :class="{ active: activeLeaderboardTab === 'crossword' }"
                    @click="activeLeaderboardTab = 'crossword'">Crossword</button>
                <button class="tab" :class="{ active: activeLeaderboardTab === 'overall' }"
                    @click="activeLeaderboardTab = 'overall'">Overall</button>
                
            </div>

            <div class="table-card">
                <!-- Quiz Leaderboard -->
                <div class="leaderboard-block" v-show="activeLeaderboardTab === 'quiz' || activeLeaderboardTab === 'all'">
                    <div class="leaderboard mx-auto">
                        <div class="leaderboard-title">🏆 Quiz Leaderboard</div>
                        <ul class="leaderboard-list">
                            <li v-for="(leader, index) in quizLeaders" :key="leader.user_id" :class="{ top: index === 0 }">
                                <span class="leaderboard-rank">@{{ index + 1 }}</span>
                                <span class="leaderboard-name">@{{ leader.user_name }}</span>
                                <span class="leaderboard-score">@{{ leader.overall_score }}</span>
                            </li>
                            <li v-if="quizLeaders.length === 0" style="justify-content: center; color: #6b7280;">
                                No scores on the leaderboard yet.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- 4 Pics 1 Word Leaderboard -->
                <div class="leaderboard-block" v-show="activeLeaderboardTab === '4pic' || activeLeaderboardTab === 'all'">
                    <div class="leaderboard mx-auto">
                        <div class="leaderboard-title">🏆 4 Pics 1 Word Leaderboard</div>
                        <ul class="leaderboard-list">
                            <li v-for="(leader, index) in picwordLeaders" :key="leader.user_id"
                                :class="{ top: index === 0 }">
                                <span class="leaderboard-rank">@{{ index + 1 }}</span>
                                <span class="leaderboard-name">@{{ leader.user_name }}</span>
                                <span class="leaderboard-score">@{{ leader.overall_score }}</span>
                            </li>
                            <li v-if="picwordLeaders.length === 0" style="justify-content: center; color: #6b7280;">
                                No scores on the leaderboard yet.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Crossword Leaderboard -->
                <div class="leaderboard-block" v-show="activeLeaderboardTab === 'crossword' || activeLeaderboardTab === 'all'">
                    <div class="leaderboard mx-auto">
                        <div class="leaderboard-title">🏆 Crossword Leaderboard</div>
                        <ul class="leaderboard-list">
                            <li v-for="(leader, index) in crosswordLeaders" :key="leader.user_id"
                                :class="{ top: index === 0 }">
                                <span class="leaderboard-rank">@{{ index + 1 }}</span>
                                <span class="leaderboard-name">@{{ leader.user_name }}</span>
                                <span class="leaderboard-score">@{{ leader.overall_score }}</span>
                            </li>
                            <li v-if="crosswordLeaders.length === 0" style="justify-content: center; color: #6b7280;">
                                No scores on the leaderboard yet.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Overall Leaderboard -->
                <div class="leaderboard-block" v-show="activeLeaderboardTab === 'overall' || activeLeaderboardTab === 'all'">
                    <div class="leaderboard mx-auto">
                        <div class="leaderboard-title">🏆 Overall Leaderboard</div>
                        <ul class="leaderboard-list">
                            <li v-for="(leader, index) in overallLeaders" :key="index" :class="{ top: index === 0 }">
                                <span class="leaderboard-rank">@{{ index + 1 }}</span>
                                <span class="leaderboard-name">@{{ leader.user_name }}</span>
                                <div style="margin-top: 8px; font-size: 0.8rem; color: #6b7280;">
                                    Q: @{{ leader.quiz_score }} | P: @{{ leader.picword_score }} | C: @{{
                                    leader.crossword_score }}
                                    &nbsp;&nbsp;&nbsp;
                                </div>
                                <span class="leaderboard-score">@{{ leader.total_score }}</span>
                            </li>
                            <li v-if="overallLeaders.length === 0" style="justify-content: center; color: #6b7280;">
                                No scores on the overall leaderboard yet.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- Game Management Section -->
        <section id="games" class="section">
            <h1 class="page-title">Game Management</h1>

            <!-- Tabs for different games -->
            <div class="tabs">
                <button class="tab active" data-game="quiz">Quiz Game</button>
                <button class="tab" data-game="4pic">4 Pics 1 Word</button>
                <button class="tab" data-game="crossword">Crossword</button>
            </div>

            <div class="table-card">
                <!-- Quiz Questions Management -->
                <div class="game-management-block" data-game="quiz" style="display:block">
                    <div class="management-header">
                        <h3 class="management-title">Quiz Questions Management</h3>
                        <button class="btn-primary" onclick="showQuizForm()">+ Add Question</button>
                    </div>

                    @php
                        $difficulties = ['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'];
                    @endphp

                    <!-- Quiz questions are now rendered by Vue (reactive) -->
                    <template v-for="(diffLabel, diffKey) in { easy: 'Easy', medium: 'Medium', hard: 'Hard' }"
                        :key="diffKey">
                        <div class="difficulty-section">
                            <h4 class="difficulty-title">@{{ diffLabel }} Level</h4>
                            <div class="questions-list" :id="`quiz-${diffKey}`">
                                <div v-if="quizQuestions[diffKey] && quizQuestions[diffKey].length">
                                    <div class="question-card" v-for="q in quizQuestions[diffKey]" :key="q.id"
                                        :data-id="q.id">
                                        <div class="question-header">
                                            <span class="question-order">#@{{ q.order }}</span>
                                            <button class="btn-edit" @click="editQuizQuestion(q.id)">Edit</button>
                                            <button class="btn-delete" @click="deleteQuizQuestion(q.id)">Delete</button>
                                        </div>
                                        <div class="question-content">
                                            <p><strong>Question:</strong> @{{ q.question }}</p>
                                            <p><strong>Type:</strong> @{{ formatQuestionType(q.question_type) }}</p>
                                            <p v-if="q.image"><strong>Image:</strong> @{{ q.image }}</p>
                                            <p v-if="q.question_type === 'text_answer'"><strong>Answer:</strong> @{{
                                                q.answer }}</p>
                                            <p v-else-if="q.question_type === 'true_false'"><strong>Correct:</strong> @{{
                                                q.correct ? 'True' : 'False' }}</p>
                                            <div v-else-if="q.question_type === 'multiple_choice'">
                                                <p><strong>Options:</strong> @{{ (q.answers || []).join(', ') }}</p>
                                                <p><strong>Correct Index:</strong> @{{ q.correct_index }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p v-else class="no-data">No questions for @{{ diffLabel }} level yet.</p>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Picword Puzzles Management -->
                <div class="game-management-block" data-game="4pic" style="display:none">
                    <div class="management-header">
                        <h3 class="management-title">4 Pics 1 Word Management</h3>
                        <button class="btn-primary" onclick="showPicwordForm()">+ Add Puzzle</button>
                    </div>

                    <!-- Picword puzzles (rendered reactively by Vue) -->
                    <template v-for="(diffLabel, diffKey) in { easy: 'Easy', medium: 'Medium', hard: 'Hard' }" :key="diffKey">
                        <div class="difficulty-section">
                            <h4 class="difficulty-title">@{{ diffLabel }} Level</h4>
                            <div class="puzzles-list" :id="`picword-${diffKey}`">
                                <div v-if="picwordPuzzles[diffKey] && picwordPuzzles[diffKey].length">
                                    <div class="puzzle-card" v-for="p in picwordPuzzles[diffKey]" :key="p.id" :data-id="p.id">
                                        <div class="puzzle-header">
                                            <span class="puzzle-order">#@{{ p.order }}</span>
                                            <button class="btn-edit" @click="editPicwordPuzzle(p.id)">Edit</button>
                                            <button class="btn-delete" @click="deletePicwordPuzzle(p.id)">Delete</button>
                                        </div>
                                        <div class="puzzle-content">
                                            <p><strong>Word:</strong> @{{ p.word }}</p>
                                            <p><strong>Images:</strong></p>
                                            <ul>
                                                <li v-for="img in (p.images || [])">@{{ img }}</li>
                                            </ul>
                                            <p><strong>Hints:</strong> @{{ (p.hints || []).join(', ') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <p v-else class="no-data">No puzzles for @{{ diffLabel }} level yet.</p>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Crossword Words Management -->
                <div class="game-management-block" data-game="crossword" style="display:none">
                    <div class="management-header">
                        <h3 class="management-title">Crossword Management</h3>
                        <button class="btn-primary" onclick="showCrosswordForm()">+ Add Crossword</button>
                    </div>

                    <div class="crosswords-list">
                        <div v-if="crosswordWords && crosswordWords.length">
                            <div class="crossword-card" v-for="cw in crosswordWords" :key="cw.id" :data-id="cw.id">
                                <div class="crossword-header">
                                    <span class="difficulty-badge">@{{ cw.difficulty ? (cw.difficulty.charAt(0).toUpperCase()+cw.difficulty.slice(1)) : '' }}</span>
                                    <button class="btn-edit" @click="editCrosswordWord(cw.id)">Edit</button>
                                    <button class="btn-delete" @click="deleteCrosswordWord(cw.id)">Delete</button>
                                </div>
                                <div class="crossword-content">
                                    <p><strong>Grid Size:</strong> @{{ cw.grid_size }}x@{{ cw.grid_size }}</p>
                                    <p><strong>Time Limit:</strong> @{{ Math.floor((cw.time_limit || 0) / 60) }}:@{{ String((cw.time_limit || 0) % 60).padStart(2, '0') }}</p>
                                    <p><strong>Words (@{{ (cw.words || []).length }}):</strong> @{{ (cw.words || []).join(', ') }}</p>
                                </div>
                            </div>
                        </div>
                        <p v-else class="no-data">No crossword configurations yet.</p>
                    </div>
                </div>

                <!-- Overall Leaderboard -->
                <div class="leaderboard-block" data-game="overall" style="display:none">
                    <div class="leaderboard mx-auto">
                        <div class="leaderboard-title">🏆 Overall Leaderboard</div>
                        <div
                            style="margin-bottom: 20px; padding: 15px; background: rgba(0, 119, 182, 0.1); border-radius: 10px; text-align: center;">
                            <small style="color: #5C677D;">Combined scores from all games</small>
                        </div>
                        <ul class="leaderboard-list">
                            @if(isset($overallLeaders) && $overallLeaders->count() > 0)
                                @foreach($overallLeaders as $i => $leader)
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
            </div>

            <!-- Modals for Forms -->
            @include('admin.modals.quiz-question-modal')
            @include('admin.modals.picword-puzzle-modal')
            @include('admin.modals.crossword-word-modal')
        </section>

        <script>
            // Robust tab switching for Game Management
            document.addEventListener('DOMContentLoaded', function () {
                const tabsContainer = document.querySelector('#games .tabs');
                if (!tabsContainer) return;

                const tabs = Array.from(tabsContainer.querySelectorAll('.tab'));
                const blocks = Array.from(document.querySelectorAll('#games .game-management-block'));

                function setActive(game) {
                    blocks.forEach(b => {
                        b.style.display = (b.getAttribute('data-game') === game) ? 'block' : 'none';
                    });
                    tabs.forEach(t => {
                        if (t.getAttribute('data-game') === game) t.classList.add('active');
                        else t.classList.remove('active');
                    });
                }

                // Live preview for selected picword images
                (function () {
                    const fileInput = document.getElementById('picwordImagesFiles');
                    const preview = document.getElementById('picwordImagesPreview');
                    if (!fileInput || !preview) return;
                    fileInput.addEventListener('change', function () {
                        preview.innerHTML = '';
                        const files = Array.from(fileInput.files || []);
                        files.slice(0, 4).forEach(function (f) {
                            const img = document.createElement('img');
                            img.style.width = '80px'; img.style.height = '80px'; img.style.objectFit = 'cover'; img.style.borderRadius = '6px';
                            img.src = URL.createObjectURL(f);
                            preview.appendChild(img);
                        });
                    });
                })();
                // Attach listeners
                tabs.forEach(tab => {
                    tab.addEventListener('click', function (e) {
                        const game = this.getAttribute('data-game');
                        setActive(game);
                    });
                });

                // Determine initial active tab: prefer any pre-marked '.active', else first tab
                const preActive = tabs.find(t => t.classList.contains('active'));
                const initial = preActive ? preActive.getAttribute('data-game') : (tabs[0] && tabs[0].getAttribute('data-game'));
                if (initial) setActive(initial);
            });
        </script>

        <!-- Game Management JavaScript -->
        <script>
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            // ========== QUIZ QUESTION MANAGEMENT ==========
            function showQuizForm(id = null) {
                const modal = document.getElementById('quizModal');
                const form = document.getElementById('quizQuestionForm');
                const title = document.getElementById('quizModalTitle');

                form.reset();
                document.getElementById('quizQuestionId').value = id || '';
                title.textContent = id ? 'Edit Quiz Question' : 'Add Quiz Question';

                if (id) {
                    // Fetch question data
                    fetch(`/admin/games/quiz-question/${id}`)
                        .then(res => res.json())
                        .then(data => {
                            populateQuizForm(data);
                            toggleQuizAnswerFields();
                        })
                        .catch(err => {
                            alert('Error loading question data');
                            console.error(err);
                        });
                } else {
                    toggleQuizAnswerFields();
                }

                modal.style.display = 'block';
            }

            function populateQuizForm(data) {
                document.getElementById('quizQuestionId').value = data.id;
                document.getElementById('quizDifficulty').value = data.difficulty;
                document.getElementById('quizQuestion').value = data.question;
                // Do not set a value on file inputs (browsers disallow programmatic file selection).
                // If there's an existing image URL, render it in an optional preview element (if present).
                const quizImgPreview = document.getElementById('quizImagePreview');
                if (quizImgPreview) {
                    if (data.image) {
                        quizImgPreview.src = data.image.startsWith('http') ? data.image : ('/' + String(data.image).replace(/^\//, ''));
                        quizImgPreview.style.display = 'inline-block';
                    } else {
                        quizImgPreview.style.display = 'none';
                    }
                }
                document.getElementById('quizQuestionType').value = data.question_type;
                document.getElementById('quizOrder').value = data.order;

                if (data.question_type === 'text_answer') {
                    document.getElementById('quizAnswer').value = data.answer || '';
                } else if (data.question_type === 'true_false') {
                    document.getElementById('quizCorrect').value = data.correct ? '1' : '0';
                } else if (data.question_type === 'multiple_choice') {
                    document.getElementById('quizAnswers').value = data.answers ? data.answers.join('\n') : '';
                    document.getElementById('quizCorrectIndex').value = data.correct_index || 0;
                }
            }

            function toggleQuizAnswerFields() {
                const type = document.getElementById('quizQuestionType').value;
                document.getElementById('textAnswerFields').style.display = type === 'text_answer' ? 'block' : 'none';
                document.getElementById('trueFalseFields').style.display = type === 'true_false' ? 'block' : 'none';
                document.getElementById('multipleChoiceFields').style.display = type === 'multiple_choice' ? 'block' : 'none';
            }

            function closeQuizModal() {
                document.getElementById('quizModal').style.display = 'none';
            }

            function saveQuizQuestion(event) {
                event.preventDefault();
                const form = event.target;
                const formData = new FormData(form);
                const id = formData.get('id');
                const data = {};

                formData.forEach((value, key) => {
                    if (key === 'answers') {
                        data[key] = value.split('\n').filter(v => v.trim());
                    } else if (key === 'correct') {
                        data[key] = value === '1';
                    } else if (key === 'correct_index' || key === 'order') {
                        data[key] = parseInt(value);
                    } else {
                        data[key] = value;
                    }
                });

                const url = id ? `/admin/games/quiz-question/${id}` : '/admin/games/quiz-question';
                const method = id ? 'PUT' : 'POST';

                // If an image file is selected, send multipart FormData, otherwise send JSON
                const fileInput = form.querySelector('#quizImage');
                if (fileInput && fileInput.files && fileInput.files.length > 0) {
                    const fd = new FormData();
                    // Append scalar fields
                    fd.append('difficulty', formData.get('difficulty'));
                    fd.append('question', formData.get('question'));
                    fd.append('question_type', formData.get('question_type'));
                    fd.append('order', formData.get('order'));
                    // append answers as array if present
                    const answersRaw = formData.get('answers');
                    if (answersRaw) {
                        answersRaw.split('\n').filter(v => v.trim()).forEach(a => fd.append('answers[]', a));
                    }
                    // append other special fields
                    if (formData.get('answer') !== null) fd.append('answer', formData.get('answer'));
                    if (formData.get('correct') !== null) fd.append('correct', formData.get('correct'));
                    if (formData.get('correct_index') !== null) fd.append('correct_index', formData.get('correct_index'));

                    fd.append('image', fileInput.files[0]);

                    // If we're editing (PUT) and sending multipart/form-data, use POST + _method override
                    let fetchMethod = method;
                    if (method === 'PUT') {
                        fd.append('_method', 'PUT');
                        fetchMethod = 'POST';
                    }

                    fetch(url, {
                        method: fetchMethod,
                        headers: { 'X-CSRF-TOKEN': csrfToken },
                        body: fd
                    })
                        .then(res => res.json())
                        .then(resultHandler)
                        .catch(err => { alert('Error saving question'); console.error(err); });
                } else {
                    fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(data)
                    })
                        .then(res => res.json())
                        .then(resultHandler)
                        .catch(err => { alert('Error saving question'); console.error(err); });
                }

                function resultHandler(result) {
                    if (result.success) {
                        console.debug('saveQuizQuestion result:', result);
                        alert('Question saved successfully!');
                        try { if (result.data) (window.adminApp || adminApp)?.addOrUpdateQuizQuestion(result.data); } catch (e) { console.warn(e); }
                        try { const a = window.adminApp || adminApp; if (typeof a?.fetchQuizQuestions === 'function') a.fetchQuizQuestions(); } catch (e) { console.warn(e); }
                        try { if (result.data) updateQuizCardDOM(result.data); } catch (e) { console.warn('updateQuizCardDOM failed', e); }
                        closeQuizModal();
                    } else {
                        alert('Error saving question: ' + (result.message || 'Unknown error'));
                    }
                }
                }

            // Hide existing preview when a new file is chosen for quiz image
            (function(){
                const quizFile = document.getElementById('quizImage');
                const quizPreview = document.getElementById('quizImagePreview');
                if (quizFile && quizPreview) {
                    quizFile.addEventListener('change', function(){
                        if (this.files && this.files.length > 0) {
                            quizPreview.style.display = 'none';
                        }
                    });
                }
            })();

                function editQuizQuestion(id) {
                    showQuizForm(id);
                }

                function updateQuizCardDOM(item) {
                    if (!item || !item.id) return;
                    const card = document.querySelector(`.question-card[data-id="${item.id}"]`);
                    if (!card) return;

                    const orderEl = card.querySelector('.question-order');
                    if (orderEl) orderEl.textContent = `#${item.order || ''}`;

                    const content = card.querySelector('.question-content');
                    if (!content) return;

                    const parts = [];
                    parts.push(`<p><strong>Question:</strong> ${escapeHtml(item.question || '')}</p>`);
                    parts.push(`<p><strong>Type:</strong> ${escapeHtml((item.question_type || '').replace(/_/g, ' ').replace(/(^|\s)\S/g, t => t.toUpperCase()))}</p>`);
                    if (item.image) parts.push(`<p><strong>Image:</strong> ${escapeHtml(item.image)}</p>`);

                    if (item.question_type === 'text_answer') {
                        parts.push(`<p><strong>Answer:</strong> ${escapeHtml(item.answer || '')}</p>`);
                    } else if (item.question_type === 'true_false') {
                        parts.push(`<p><strong>Correct:</strong> ${item.correct ? 'True' : 'False'}</p>`);
                    } else if (item.question_type === 'multiple_choice') {
                        parts.push(`<p><strong>Options:</strong> ${escapeHtml((item.answers || []).join(', '))}</p>`);
                        parts.push(`<p><strong>Correct Index:</strong> ${escapeHtml(String(item.correct_index || 0))}</p>`);
                    }

                    content.innerHTML = parts.join('\n');
                }

                function escapeHtml(text) {
                    return String(text)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                function updatePicwordCardDOM(item) {
                    if (!item || !item.id) return;
                    const card = document.querySelector(`.puzzle-card[data-id="${item.id}"]`);
                    if (!card) return;

                    const orderEl = card.querySelector('.puzzle-order');
                    if (orderEl) orderEl.textContent = `#${item.order || ''}`;

                    const content = card.querySelector('.puzzle-content');
                    if (!content) return;

                    const parts = [];
                    parts.push(`<p><strong>Word:</strong> ${escapeHtml(item.word || '')}</p>`);

                    const images = item.images || [];
                    if (images.length) {
                        parts.push('<p><strong>Images:</strong></p>');
                        parts.push('<ul>');
                        images.forEach(img => parts.push(`<li>${escapeHtml(img)}</li>`));
                        parts.push('</ul>');
                    }

                    const hints = item.hints || [];
                    parts.push(`<p><strong>Hints:</strong> ${escapeHtml(hints.join(', '))}</p>`);

                    content.innerHTML = parts.join('\n');
                }

                function updateCrosswordCardDOM(item) {
                    if (!item || !item.id) return;
                    const card = document.querySelector(`.crossword-card[data-id="${item.id}"]`);
                    if (!card) return;

                    const headerBadge = card.querySelector('.difficulty-badge');
                    if (headerBadge && item.difficulty) headerBadge.textContent = item.difficulty.charAt(0).toUpperCase() + item.difficulty.slice(1);

                    const content = card.querySelector('.crossword-content');
                    if (!content) return;

                    const grid = item.grid_size || '';
                    const time = item.time_limit || 0;
                    const minutes = Math.floor(time / 60);
                    const seconds = String(time % 60).padStart(2, '0');
                    const words = (item.words || []).join(', ');

                    const parts = [];
                    parts.push(`<p><strong>Grid Size:</strong> ${escapeHtml(String(grid))}x${escapeHtml(String(grid))}</p>`);
                    parts.push(`<p><strong>Time Limit:</strong> ${escapeHtml(String(minutes))}:${escapeHtml(seconds)}</p>`);
                    parts.push(`<p><strong>Words (${escapeHtml(String((item.words || []).length))}):</strong> ${escapeHtml(words)}</p>`);

                    content.innerHTML = parts.join('\n');
                }

                function deleteQuizQuestion(id) {
                    if (!confirm('Are you sure you want to delete this question?')) return;

                    fetch(`/admin/games/quiz-question/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(res => res.json())
                            .then(result => {
                                if (result.success) {
                                    console.debug('deleteQuizQuestion result:', result);
                                    alert('Question deleted successfully!');
                                    try { const a = window.adminApp || adminApp; if (typeof a?.fetchQuizQuestions === 'function') a.fetchQuizQuestions(); } catch (e) { console.warn(e); }
                                } else {
                                    alert('Error deleting question');
                                }
                            })
                        .catch(err => {
                            alert('Error deleting question');
                            console.error(err);
                        });
                }

                // ========== PICWORD PUZZLE MANAGEMENT ==========
                function showPicwordForm(id = null) {
                    const modal = document.getElementById('picwordModal');
                    const form = document.getElementById('picwordPuzzleForm');
                    const title = document.getElementById('picwordModalTitle');

                    form.reset();
                    document.getElementById('picwordPuzzleId').value = id || '';
                    title.textContent = id ? 'Edit Picword Puzzle' : 'Add Picword Puzzle';

                        if (id) {
                            fetch(`/admin/games/picword-puzzle/${id}`)
                                .then(res => res.json())
                                .then(data => {
                                    document.getElementById('picwordPuzzleId').value = data.id;
                                    document.getElementById('picwordDifficulty').value = data.difficulty;
                                    document.getElementById('picwordWord').value = data.word;
                                    document.getElementById('picwordHints').value = data.hints ? data.hints.join('\n') : '';
                                    document.getElementById('picwordOrder').value = data.order;

                                    // populate hidden paths and preview current images
                                    const pathsField = document.getElementById('picwordImagesPaths');
                                    const preview = document.getElementById('picwordImagesPreview');
                                    if (pathsField) pathsField.value = (data.images && Array.isArray(data.images)) ? data.images.join('\n') : '';
                                    if (preview) {
                                        preview.innerHTML = '';
                                        (data.images || []).forEach(function (p) {
                                            const img = document.createElement('img');
                                            img.src = p.startsWith('http') ? p : ('/' + p.replace(/^\//, ''));
                                            img.style.width = '80px'; img.style.height = '80px'; img.style.objectFit = 'cover'; img.style.borderRadius = '6px';
                                            preview.appendChild(img);
                                        });
                                    }
                                })
                                .catch(err => {
                                    alert('Error loading puzzle data');
                                    console.error(err);
                                });
                        }

                    modal.style.display = 'block';
                }

                function closePicwordModal() {
                    document.getElementById('picwordModal').style.display = 'none';
                }

                function savePicwordPuzzle(event) {
                    event.preventDefault();
                    const form = event.target;
                    const id = form.querySelector('#picwordPuzzleId')?.value || '';
                    const url = id ? `/admin/games/picword-puzzle/${id}` : '/admin/games/picword-puzzle';
                    const method = id ? 'PUT' : 'POST';

                    const formData = new FormData();
                    formData.append('difficulty', form.querySelector('#picwordDifficulty')?.value || 'easy');
                    formData.append('word', form.querySelector('#picwordWord')?.value || '');
                    const hintsArr = (form.querySelector('#picwordHints')?.value || '').split('\n').filter(v => v.trim());
                    hintsArr.forEach(function(h) { formData.append('hints[]', h); });
                    formData.append('order', parseInt(form.querySelector('#picwordOrder')?.value || 0));

                    // Append files if present
                    const fileInput = form.querySelector('#picwordImagesFiles');
                    let filesAppended = false;
                    if (fileInput && fileInput.files && fileInput.files.length > 0) {
                        for (let i = 0; i < fileInput.files.length; i++) {
                            formData.append('images[]', fileInput.files[i]);
                        }
                        filesAppended = true;
                    }

                    // If no files uploaded and we have existing paths, append those so server keeps them
                    if (!filesAppended) {
                        const existing = (document.getElementById('picwordImagesPaths')?.value || '').split('\n').filter(v => v.trim());
                        existing.forEach(function (p) {
                            formData.append('images[]', p);
                        });
                    }

                    // If editing (PUT) with multipart data, use POST + _method override so PHP can parse files
                    let picFetchMethod = method;
                    if (method === 'PUT') {
                        formData.append('_method', 'PUT');
                        picFetchMethod = 'POST';
                    }

                    // Send multipart/form-data; do not set Content-Type so browser sets boundary
                    fetch(url, {
                        method: picFetchMethod,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: formData
                    })
                        .then(res => res.json())
                        .then(result => {
                            if (result.success) {
                                console.debug('savePicwordPuzzle result:', result);
                                alert('Puzzle saved successfully!');
                                try { if (result.data) (window.adminApp || adminApp)?.addOrUpdatePicwordPuzzle(result.data); } catch(e){ console.warn(e); }
                                try { if (result.data) updatePicwordCardDOM(result.data); } catch (e) { console.warn('updatePicwordCardDOM failed', e); }
                                try { const a = window.adminApp || adminApp; if (typeof a?.fetchPicwordPuzzles === 'function') a.fetchPicwordPuzzles(); } catch(e){console.warn(e);}                
                                closePicwordModal();
                            } else {
                                alert('Error saving puzzle: ' + (result.message || 'Unknown error'));
                            }
                        })
                        .catch(err => {
                            alert('Error saving puzzle');
                            console.error(err);
                        });
                }

                function editPicwordPuzzle(id) {
                    showPicwordForm(id);
                }

                function deletePicwordPuzzle(id) {
                    if (!confirm('Are you sure you want to delete this puzzle?')) return;

                    fetch(`/admin/games/picword-puzzle/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(res => res.json())
                            .then(result => {
                            if (result.success) {
                                console.debug('deletePicwordPuzzle result:', result);
                                alert('Puzzle deleted successfully!');
                                try { const a = window.adminApp || adminApp; if (typeof a?.fetchPicwordPuzzles === 'function') a.fetchPicwordPuzzles(); } catch (e) { console.warn(e); }
                                try {
                                    const removedId = result.id || id;
                                    const card = document.querySelector(`.puzzle-card[data-id="${removedId}"]`);
                                    if (card) card.remove();
                                } catch (e) { console.warn('remove puzzle DOM fallback failed', e); }
                            } else {
                                alert('Error deleting puzzle');
                            }
                        })
                        .catch(err => {
                            alert('Error deleting puzzle');
                            console.error(err);
                        });
                }

                // ========== CROSSWORD WORD MANAGEMENT ==========
                function showCrosswordForm(id = null) {
                    const modal = document.getElementById('crosswordModal');
                    const form = document.getElementById('crosswordWordForm');
                    const title = document.getElementById('crosswordModalTitle');

                    form.reset();
                    document.getElementById('crosswordWordId').value = id || '';
                    title.textContent = id ? 'Edit Crossword' : 'Add Crossword';

                    if (id) {
                        fetch(`/admin/games/crossword-word/${id}`)
                            .then(res => res.json())
                            .then(data => {
                                document.getElementById('crosswordWordId').value = data.id;
                                document.getElementById('crosswordDifficulty').value = data.difficulty;
                                document.getElementById('crosswordWords').value = data.words ? data.words.join('\n') : '';
                                document.getElementById('crosswordGridSize').value = data.grid_size;
                                document.getElementById('crosswordTimeLimit').value = data.time_limit;
                            })
                            .catch(err => {
                                alert('Error loading crossword data');
                                console.error(err);
                            });
                    }

                    modal.style.display = 'block';
                }

                function closeCrosswordModal() {
                    document.getElementById('crosswordModal').style.display = 'none';
                }

                function saveCrosswordWord(event) {
                    event.preventDefault();
                    const form = event.target;
                    const formData = new FormData(form);
                    const id = formData.get('id');
                    const data = {};

                    formData.forEach((value, key) => {
                        if (key === 'words') {
                            data[key] = value.split('\n').filter(v => v.trim()).map(w => w.toUpperCase());
                        } else if (key === 'grid_size' || key === 'time_limit') {
                            data[key] = parseInt(value);
                        } else {
                            data[key] = value;
                        }
                    });

                    const url = id ? `/admin/games/crossword-word/${id}` : '/admin/games/crossword-word';
                    const method = id ? 'PUT' : 'POST';

                    fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(data)
                    })
                        .then(res => res.json())
                        .then(result => {
                        if (result.success) {
                            console.debug('saveCrosswordWord result:', result);
                            alert('Crossword saved successfully!');
                            try { if (result.data) (window.adminApp || adminApp)?.addOrUpdateCrosswordWord(result.data); } catch(e) { console.warn(e); }
                            try { const a = window.adminApp || adminApp; if (typeof a?.fetchCrosswordWords === 'function') a.fetchCrosswordWords(); } catch(e) { console.warn(e); }
                            closeCrosswordModal();
                        } else {
                            alert('Error saving crossword: ' + (result.message || 'Unknown error'));
                        }
                    })
                        .catch(err => {
                            alert('Error saving crossword');
                            console.error(err);
                        });
                }

                function editCrosswordWord(id) {
                    showCrosswordForm(id);
                }

                function deleteCrosswordWord(id) {
                    if (!confirm('Are you sure you want to delete this crossword?')) return;

                    fetch(`/admin/games/crossword-word/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(res => res.json())
                        .then(result => {
                            if (result.success) {
                                console.debug('deleteCrosswordWord result:', result);
                                alert('Crossword deleted successfully!');
                                try { const a = window.adminApp || adminApp; if (typeof a?.fetchCrosswordWords === 'function') a.fetchCrosswordWords(); } catch(e) { console.warn(e); }
                                try {
                                    const removedId = result.id || id;
                                    const card = document.querySelector(`.crossword-card[data-id="${removedId}"]`);
                                    if (card) card.remove();
                                } catch (e) { console.warn('remove crossword DOM fallback failed', e); }
                            } else {
                                alert('Error deleting crossword');
                            }
                        })
                        .catch(err => {
                            alert('Error deleting crossword');
                            console.error(err);
                        });
                }

                window.onclick = function (event) {
                    const modals = ['quizModal', 'picwordModal', 'crosswordModal'];
                    modals.forEach(modalId => {
                        const modal = document.getElementById(modalId);
                        if (event.target === modal) {
                            modal.style.display = 'none';
                        }
                    });
                }
            </script>

            <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
            <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.11.2/echo.iife.min.js" integrity="sha512-5oIh5K2y3g2w1r1q3i7GqF4Cnk2v3Zy6m8k9s4v1fM3kqJ6ZtQ8eQkWlqJk1v0k3Y8Q2wQ9pQ2v1Z3jA6m3Gw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

            <script>
                const { createApp, ref, computed, onMounted } = Vue;

                axios.defaults.headers.common["X-CSRF-TOKEN"] =
                    document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

                try {
                    const pusherKey = '{{ env("PUSHER_APP_KEY", "") }}';
                    const pusherCluster = '{{ env("PUSHER_APP_CLUSTER", "mt1") }}';
                    const wsHost = '{{ env("LARAVEL_WEBSOCKETS_HOST", request()->getHost()) }}';
                    const wsPort = {{ env("LARAVEL_WEBSOCKETS_PORT", 6001) }};
                    const forceTLS = {{ env("PUSHER_APP_ENCRYPTED", false) ? 'true' : 'false' }};

                    console.info('Realtime polling enabled: admin will poll /admin/api/leaderboards');

                    const ADMIN_POLL_INTERVAL = {{ intval(env('ADMIN_POLL_INTERVAL', 3000)) }};
                } catch (err) {
                    console.warn('Echo init failed', err);
                }

                const POLL_INTERVAL = (typeof ADMIN_POLL_INTERVAL === 'number' && ADMIN_POLL_INTERVAL >= 1000)
                    ? ADMIN_POLL_INTERVAL
                    : 3000;

                const adminApp = createApp({
                    setup() {
                    const quizQuestions = ref(@json($quizQuestions ?? new stdClass()));
                    const picwordPuzzles = ref(@json($picwordPuzzles ?? new stdClass()));
                    const crosswordWords = ref(@json($crosswordWords ?? []));

                    const normalizeGrouped = (grouped) => {
                        if (!grouped || typeof grouped !== 'object') return grouped;
                        const out = {};
                        Object.keys(grouped).forEach(k => {
                            const val = grouped[k];
                            out[k] = Array.isArray(val) ? val : (val ? Object.values(val) : []);
                        });
                        return out;
                    };
                    try { quizQuestions.value = normalizeGrouped(quizQuestions.value || {}); } catch(e) { console.warn('normalize quizQuestions failed', e); }
                    try { picwordPuzzles.value = normalizeGrouped(picwordPuzzles.value || {}); } catch(e) { console.warn('normalize picwordPuzzles failed', e); }
                    ['easy','medium','hard'].forEach(k => {
                        if (!Array.isArray(quizQuestions.value[k])) quizQuestions.value[k] = [];
                        if (!Array.isArray(picwordPuzzles.value[k])) picwordPuzzles.value[k] = [];
                    });
                    if (crosswordWords.value && !Array.isArray(crosswordWords.value)) crosswordWords.value = Object.values(crosswordWords.value || {});
                    const users = ref(@json($users ?? []));
                    @php
                        $defaultStats = [
                            'total_users' => 0,
                            'active_users' => 0,
                            'most_played_game' => 'None',
                            'game_stats' => [],
                            'users_per_day' => []
                        ];
                    @endphp
                    const statistics = ref(@json($stats ?? $defaultStats));
                        const userSearch = ref('');
                        const filteredUsers = ref([]);
                        const activeLeaderboardTab = ref('quiz');

                        const quizLeaders = ref(@json($quizLeaders ?: []));
                        const picwordLeaders = ref(@json($picwordLeaders ?: []));
                        const crosswordLeaders = ref(@json($crosswordLeaders ?: []));
                        const overallLeaders = ref([]);

                        filteredUsers.value = users.value;

                        const addOrUpdateQuizQuestion = (item) => {
                            if (!item || !item.difficulty) return;
                            const diff = item.difficulty;

                            for (const d in quizQuestions.value) {
                                const idx = (quizQuestions.value[d] || []).findIndex(q => q.id == item.id);
                                if (idx >= 0) quizQuestions.value[d].splice(idx, 1);
                            }

                            if (!quizQuestions.value[diff]) quizQuestions.value[diff] = [];
                            quizQuestions.value[diff].push(item);

                            quizQuestions.value[diff].sort((a, b) => (a.order || 0) - (b.order || 0));
                            console.debug('addOrUpdateQuizQuestion applied for', item.id, '-> difficulty', diff);
                        };

                        const removeQuizQuestionById = (id) => {
                            if (!id) return;
                            for (const diff in quizQuestions.value) {
                                const idx = quizQuestions.value[diff].findIndex(q => q.id == id);
                                if (idx >= 0) {
                                    quizQuestions.value[diff].splice(idx, 1);
                                    return true;
                                }
                            }
                            return false;
                        };

                        const addOrUpdatePicwordPuzzle = (item) => {
                            if (!item || !item.difficulty) return;
                            const diff = item.difficulty;
                            for (const d in picwordPuzzles.value) {
                                const idx = (picwordPuzzles.value[d] || []).findIndex(p => p.id == item.id);
                                if (idx >= 0) picwordPuzzles.value[d].splice(idx, 1);
                            }
                            if (!picwordPuzzles.value[diff]) picwordPuzzles.value[diff] = [];
                            picwordPuzzles.value[diff].push(item);
                            picwordPuzzles.value[diff].sort((a,b) => (a.order||0) - (b.order||0));
                            console.debug('addOrUpdatePicwordPuzzle applied for', item.id, '-> difficulty', diff);
                        };

                        const removePicwordPuzzleById = (id) => {
                            if (!id) return false;
                            for (const diff in picwordPuzzles.value) {
                                const idx = (picwordPuzzles.value[diff] || []).findIndex(p => p.id == id);
                                if (idx >= 0) { picwordPuzzles.value[diff].splice(idx, 1); return true; }
                            }
                            return false;
                        };

                        const addOrUpdateCrosswordWord = (item) => {
                            if (!item) return;
                            const idx = crosswordWords.value.findIndex(w => w.id == item.id);
                            if (idx >= 0) crosswordWords.value.splice(idx, 1, item);
                            else crosswordWords.value.push(item);
                            crosswordWords.value.sort((a,b) => (a.id||0) - (b.id||0));
                            console.debug('addOrUpdateCrosswordWord applied', item);
                        };

                        const removeCrosswordWordById = (id) => {
                            const idx = crosswordWords.value.findIndex(w => w.id == id);
                            if (idx >= 0) { crosswordWords.value.splice(idx, 1); return true; }
                            return false;
                        };

                        const editQuizQuestion = (id) => {
                            if (typeof window.editQuizQuestion === 'function') window.editQuizQuestion(id);
                        };

                        const deleteQuizQuestion = (id) => {
                            if (typeof window.deleteQuizQuestion === 'function') window.deleteQuizQuestion(id);
                        };

                        const editPicwordPuzzle = (id) => {
                            if (typeof window.editPicwordPuzzle === 'function') window.editPicwordPuzzle(id);
                        };

                        const deletePicwordPuzzle = (id) => {
                            if (typeof window.deletePicwordPuzzle === 'function') window.deletePicwordPuzzle(id);
                        };

                        const editCrosswordWord = (id) => {
                            if (typeof window.editCrosswordWord === 'function') window.editCrosswordWord(id);
                        };

                        const deleteCrosswordWord = (id) => {
                            if (typeof window.deleteCrosswordWord === 'function') window.deleteCrosswordWord(id);
                        };

                        const calculateOverallLeaders = () => {
                            const userScores = {};

                            quizLeaders.value.forEach(leader => {
                                const userId = leader.user_id || leader.userId;
                                const userName = leader.user_name || leader.userName;
                                const score = leader.overall_score || leader.overallScore;

                                if (!userScores[userId]) {
                                    userScores[userId] = {
                                        user_id: userId,
                                        user_name: userName,
                                        quiz_score: 0,
                                        picword_score: 0,
                                        crossword_score: 0,
                                        total_score: 0
                                    };
                                }
                                userScores[userId].quiz_score = score;
                            });

                            picwordLeaders.value.forEach(leader => {
                                const userId = leader.user_id || leader.userId;
                                const userName = leader.user_name || leader.userName;
                                const score = leader.overall_score || leader.overallScore;

                                if (!userScores[userId]) {
                                    userScores[userId] = {
                                        user_id: userId,
                                        user_name: userName,
                                        quiz_score: 0,
                                        picword_score: 0,
                                        crossword_score: 0,
                                        total_score: 0
                                    };
                                }
                                userScores[userId].picword_score = score;
                            });

                            crosswordLeaders.value.forEach(leader => {
                                const userId = leader.user_id || leader.userId;
                                const userName = leader.user_name || leader.userName;
                                const score = leader.overall_score || leader.overallScore;

                                if (!userScores[userId]) {
                                    userScores[userId] = {
                                        user_id: userId,
                                        user_name: userName,
                                        quiz_score: 0,
                                        picword_score: 0,
                                        crossword_score: 0,
                                        total_score: 0
                                    };
                                }
                                userScores[userId].crossword_score = score;
                            });

                            overallLeaders.value = Object.values(userScores)
                                .map(user => {
                                    user.total_score = user.quiz_score + user.picword_score + user.crossword_score;
                                    return user;
                                })
                                .sort((a, b) => b.total_score - a.total_score)
                                .slice(0, 10);
                        };

                        calculateOverallLeaders();

                        const chartData = computed(() => {
                            const data = statistics.value.users_per_day || [];
                            if (data.length === 0) return [];

                            const maxCount = Math.max(...data.map(d => d.count));
                            return data.map(item => {
                                const date = new Date(item.date);
                                return {
                                    label: date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }),
                                    count: item.count,
                                    percentage: maxCount > 0 ? (item.count / maxCount) * 100 : 0
                                };
                            });
                        });

                        const searchUsers = () => {
                            if (!userSearch.value.trim()) {
                                filteredUsers.value = users.value;
                                return;
                            }

                            const searchTerm = userSearch.value.toLowerCase();
                            filteredUsers.value = users.value.filter(user =>
                                user.username.toLowerCase().includes(searchTerm) ||
                                user.email.toLowerCase().includes(searchTerm)
                            );
                        };

                        const getGamePlayCount = (gameName) => {
                            if (!statistics.value.game_stats) return 0;
                            const gameMap = {
                                'Quiz Game': 'quiz',
                                '4 Pics 1 Word': 'picword',
                                'Crossword': 'crossword'
                            };
                            const key = gameMap[gameName] || '';
                            return statistics.value.game_stats[key] || 0;
                        };

                        const getTotalGamePlays = () => {
                            if (!statistics.value.game_stats) return 0;
                            return Object.values(statistics.value.game_stats).reduce((a, b) => a + b, 0);
                        };

                        const formatQuestionType = (type) => {
                            if (!type) return '';
                            return String(type)
                                .replace(/_/g, ' ')
                                .replace(/\b\w/g, c => c.toUpperCase());
                        };

                        const fetchUsers = async (search = '') => {
                            try {
                                const response = await axios.get('/admin/api/users', {
                                    params: { search }
                                });
                                users.value = response.data.users;
                                filteredUsers.value = users.value;
                            } catch (error) {
                                console.error('Error fetching users:', error);
                            }
                        };

                        const fetchStatistics = async () => {
                            try {
                                const response = await axios.get('/admin/api/statistics');
                                statistics.value = response.data;
                            } catch (error) {
                                console.error('Error fetching statistics:', error);
                            }
                        };

                        const fetchLeaderboards = async () => {
                            try {
                                const response = await axios.get('/admin/api/leaderboards');
                                quizLeaders.value = response.data.quiz || [];
                                picwordLeaders.value = response.data.picword || [];
                                crosswordLeaders.value = response.data.crossword || [];
                                overallLeaders.value = response.data.overall || [];
                                if (response.data.overall && response.data.overall.length > 0) {
                                    overallLeaders.value = response.data.overall;
                                } else {
                                    calculateOverallLeaders();
                                }
                            } catch (error) {
                                console.error('Error fetching leaderboards:', error);
                            }
                        };
                        const fetchPublicLeaderboards = async () => {
                            try {
                                const resp = await axios.get('/api/leaderboard');
                                const data = resp.data || {};

                                const newQuiz = Array.isArray(data.quiz) ? data.quiz : (data.quiz || []);
                                const newPic = Array.isArray(data.picword) ? data.picword : (data.picword || []);
                                const newCross = Array.isArray(data.crossword) ? data.crossword : (data.crossword || []);
                                const newOverall = Array.isArray(data.overall) ? data.overall : (data.overall || []);

                                try {
                                    if (JSON.stringify(newQuiz) !== JSON.stringify(quizLeaders.value)) quizLeaders.value = newQuiz;
                                    if (JSON.stringify(newPic) !== JSON.stringify(picwordLeaders.value)) picwordLeaders.value = newPic;
                                    if (JSON.stringify(newCross) !== JSON.stringify(crosswordLeaders.value)) crosswordLeaders.value = newCross;
                                    if (JSON.stringify(newOverall) !== JSON.stringify(overallLeaders.value)) overallLeaders.value = newOverall;
                                } catch (err) {
                                    quizLeaders.value = newQuiz;
                                    picwordLeaders.value = newPic;
                                    crosswordLeaders.value = newCross;
                                    overallLeaders.value = newOverall;
                                }
                            } catch (err) {
                                console.error('Error fetching public leaderboard:', err);
                            }
                        };

                        const fetchPicwordPuzzles = async () => {
                            try {
                                const resp = await axios.get('/admin/games/picword-puzzles');
                                console.debug('fetchPicwordPuzzles resp:', resp);
                                if (resp.data && resp.data.data) {
                                    const normalized = {};
                                    Object.keys(resp.data.data).forEach(k => {
                                        const val = resp.data.data[k];
                                        normalized[k] = Array.isArray(val) ? val : (val ? Object.values(val) : []);
                                    });
                                    picwordPuzzles.value = normalized;
                                }
                            } catch (err) { console.error('Error fetching picword puzzles:', err); }
                        };

                        const fetchCrosswordWords = async () => {
                            try {
                                const resp = await axios.get('/admin/games/crossword-words');
                                console.debug('fetchCrosswordWords resp:', resp);
                                if (resp.data && resp.data.data) {
                                    const data = resp.data.data;
                                    const arr = [];
                                    for (const d in data) {
                                        (data[d] || []).forEach(item => arr.push(item));
                                    }
                                    crosswordWords.value = arr;
                                }
                            } catch (err) { console.error('Error fetching crossword words:', err); }
                        };

                        const fetchQuizQuestions = async () => {
                            try {
                                const response = await axios.get('/admin/games/quiz-questions');
                                console.debug('fetchQuizQuestions resp:', response);
                                if (response.data && response.data.data) {
                                        const normalized = {};
                                        Object.keys(response.data.data).forEach(k => {
                                            const val = response.data.data[k];
                                            normalized[k] = Array.isArray(val) ? val : (val ? Object.values(val) : []);
                                        });
                                        quizQuestions.value = normalized;
                                    }
                            } catch (error) {
                                console.error('Error fetching quiz questions:', error);
                            }
                        };

                        onMounted(() => {
                            fetchUsers();
                            fetchStatistics();
                            fetchLeaderboards();
                            fetchPublicLeaderboards();
                            fetchQuizQuestions();
                            fetchPicwordPuzzles();
                            fetchCrosswordWords();

                            const FULL_SYNC_EVERY = 5; 
                            let pollTick = 0;

                            const pollOnce = async () => {
                                if (document.visibilityState !== 'visible') return;

                                pollTick = (pollTick + 1) % FULL_SYNC_EVERY;

                                let activeSectionEl = document.querySelector('.section.active');
                                if (!activeSectionEl) {
                                    const secs = Array.from(document.querySelectorAll('.section'));
                                    activeSectionEl = secs.find(s => window.getComputedStyle(s).display !== 'none');
                                }

                                const activeId = activeSectionEl ? (activeSectionEl.id || '') : '';

                                const fullSync = (pollTick === 0);
                                try {
                                    if (fullSync || activeId === 'dashboard') await fetchStatistics();
                                    if (fullSync || activeId === 'users') await fetchUsers();
                                    if (fullSync || activeId === 'leaderboard') {
                                        await fetchLeaderboards();
                                        await fetchPublicLeaderboards();
                                    }
                                    if (fullSync || activeId === 'games') {
                                        await fetchQuizQuestions();
                                        await fetchPicwordPuzzles();
                                        await fetchCrosswordWords();
                                    }
                                } catch (err) {
                                    console.error('Polling error:', err);
                                }
                            };

                            const pollIntervalId = setInterval(pollOnce, POLL_INTERVAL);

                            pollOnce();

                            document.addEventListener('visibilitychange', () => {
                                if (document.visibilityState === 'hidden') return;
                                pollOnce();
                            });
                        });

                        return {
                            users,
                            statistics,
                            quizQuestions,
                            userSearch,
                            filteredUsers,
                            chartData,
                            activeLeaderboardTab,
                            quizLeaders,
                            picwordLeaders,
                            crosswordLeaders,
                            picwordPuzzles,
                            crosswordWords,
                            addOrUpdateQuizQuestion,
                            removeQuizQuestionById,
                            editQuizQuestion,
                            deleteQuizQuestion,
                            editPicwordPuzzle,
                            deletePicwordPuzzle,
                            editCrosswordWord,
                            deleteCrosswordWord,
                            addOrUpdatePicwordPuzzle,
                            removePicwordPuzzleById,
                            addOrUpdateCrosswordWord,
                            removeCrosswordWordById,
                            overallLeaders,
                            searchUsers,
                            getGamePlayCount,
                            getTotalGamePlays,
                            fetchUsers,
                            fetchStatistics,
                            fetchLeaderboards,
                            fetchQuizQuestions,
                            fetchPicwordPuzzles,
                            fetchCrosswordWords,
                            formatQuestionType
                        };
                    }
                }).mount('#app');
                try { window.adminApp = adminApp; } catch (e) { /* if adminApp isn't available, ignore */ }
            </script>
@endsection