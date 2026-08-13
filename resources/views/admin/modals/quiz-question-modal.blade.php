<!-- Quiz Question Modal -->
<div id="quizModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="quizModalTitle">Add Quiz Question</h2>
            <span class="close" onclick="closeQuizModal()">&times;</span>
        </div>
        <form id="quizQuestionForm" onsubmit="saveQuizQuestion(event)" enctype="multipart/form-data">
            <input type="hidden" id="quizQuestionId" name="id">

            <div class="form-group">
                <label class="form-label">Difficulty *</label>
                <select name="difficulty" id="quizDifficulty" class="form-select" required>
                    <option value="easy">Easy</option>
                    <option value="medium">Medium</option>
                    <option value="hard">Hard</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Question *</label>
                <textarea name="question" id="quizQuestion" class="form-textarea" required></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Image (optional)</label>
                <input type="file" name="image" id="quizImage" class="form-input" accept="image/*">
                <div style="margin-top:8px;">
                    <img id="quizImagePreview" src="" alt="Existing image"
                        style="display:none;width:100px;height:100px;object-fit:cover;border-radius:6px;" />
                </div>
                <small style="color:#6b7280;">Upload an image instead of providing a URL.</small>
            </div>

            <div class="form-group">
                <label class="form-label">Question Type *</label>
                <select name="question_type" id="quizQuestionType" class="form-select" required
                    onchange="toggleQuizAnswerFields()">
                    <option value="text_answer">Text Answer</option>
                    <option value="true_false">True/False</option>
                    <option value="multiple_choice">Multiple Choice</option>
                </select>
            </div>

            <!-- Text Answer Fields -->
            <div id="textAnswerFields" class="form-group">
                <label class="form-label">Answer *</label>
                <input type="text" name="answer" id="quizAnswer" class="form-input">
            </div>

            <!-- True/False Fields -->
            <div id="trueFalseFields" class="form-group" style="display:none;">
                <label class="form-label">Correct Answer *</label>
                <select name="correct" id="quizCorrect" class="form-select">
                    <option value="1">True</option>
                    <option value="0">False</option>
                </select>
            </div>

            <!-- Multiple Choice Fields -->
            <div id="multipleChoiceFields" class="form-group" style="display:none;">
                <label class="form-label">Answer Options (one per line) *</label>
                <textarea name="answers" id="quizAnswers" class="form-textarea"
                    placeholder="Option 1&#10;Option 2&#10;Option 3&#10;Option 4"></textarea>
                <label class="form-label" style="margin-top:10px;">Correct Answer Index (0-3) *</label>
                <input type="number" name="correct_index" id="quizCorrectIndex" class="form-input" min="0" max="3">
            </div>

            <div class="form-group">
                <label class="form-label">Order *</label>
                <input type="number" name="order" id="quizOrder" class="form-input" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Save</button>
                <button type="button" class="btn-secondary" onclick="closeQuizModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>