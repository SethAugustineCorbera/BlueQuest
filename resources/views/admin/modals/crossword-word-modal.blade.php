<!-- Crossword Word Modal -->
<div id="crosswordModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="crosswordModalTitle">Add Crossword</h2>
            <span class="close" onclick="closeCrosswordModal()">&times;</span>
        </div>
        <form id="crosswordWordForm" onsubmit="saveCrosswordWord(event)">
            <input type="hidden" id="crosswordWordId" name="id">

            <div class="form-group">
                <label class="form-label">Difficulty *</label>
                <select name="difficulty" id="crosswordDifficulty" class="form-select" required>
                    <option value="easy">Easy</option>
                    <option value="medium">Medium</option>
                    <option value="hard">Hard</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Words (one per line) *</label>
                <textarea name="words" id="crosswordWords" class="form-textarea" rows="10" required
                    placeholder="WORD1&#10;WORD2&#10;WORD3"></textarea>
                <small style="color: #6b7280;">Enter words to find, one per line (all uppercase)</small>
            </div>

            <div class="form-group">
                <label class="form-label">Grid Size *</label>
                <input type="number" name="grid_size" id="crosswordGridSize" class="form-input" required min="5"
                    max="20" placeholder="10">
                <small style="color: #6b7280;">Size of the grid (e.g., 10 for 10x10)</small>
            </div>

            <div class="form-group">
                <label class="form-label">Time Limit (seconds) *</label>
                <input type="number" name="time_limit" id="crosswordTimeLimit" class="form-input" required min="60"
                    placeholder="600">
                <small style="color: #6b7280;">Time limit in seconds (e.g., 600 for 10 minutes)</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Save</button>
                <button type="button" class="btn-secondary" onclick="closeCrosswordModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>