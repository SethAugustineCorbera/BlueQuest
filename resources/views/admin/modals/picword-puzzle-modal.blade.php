<!-- Picword Puzzle Modal -->
<div id="picwordModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="picwordModalTitle">Add Picword Puzzle</h2>
            <span class="close" onclick="closePicwordModal()">&times;</span>
        </div>
        <form id="picwordPuzzleForm" onsubmit="savePicwordPuzzle(event)" enctype="multipart/form-data">
            <input type="hidden" id="picwordPuzzleId" name="id">

            <div class="form-group">
                <label class="form-label">Difficulty *</label>
                <select name="difficulty" id="picwordDifficulty" class="form-select" required>
                    <option value="easy">Easy</option>
                    <option value="medium">Medium</option>
                    <option value="hard">Hard</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Word *</label>
                <input type="text" name="word" id="picwordWord" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Images (upload 4 images) *</label>
                <input type="file" name="images[]" id="picwordImagesFiles" class="form-input" accept="image/*" multiple
                    required>
                <div id="picwordImagesPreview" style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;"></div>
                <!-- Hidden field to preserve existing image paths when editing (one per line) -->
                <textarea name="images_paths" id="picwordImagesPaths" style="display:none;"></textarea>
                <small style="color: #6b7280; display:block; margin-top:6px;">You can upload 4 images. If editing and
                    you leave uploads empty, existing images will be kept.</small>
            </div>

            <div class="form-group">
                <label class="form-label">Hints (one per line) *</label>
                <textarea name="hints" id="picwordHints" class="form-textarea" rows="3" required
                    placeholder="Hint 1&#10;Hint 2&#10;Hint 3"></textarea>
                <small style="color: #6b7280;">Enter hints, one per line</small>
            </div>

            <div class="form-group">
                <label class="form-label">Order *</label>
                <input type="number" name="order" id="picwordOrder" class="form-input" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Save</button>
                <button type="button" class="btn-secondary" onclick="closePicwordModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>