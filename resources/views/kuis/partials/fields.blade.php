<label>Judul kuis<input name="title" required maxlength="180" value="{{ old('title', $editingQuiz?->title) }}"></label>
<label>Instruksi<textarea name="instructions" maxlength="5000" rows="3">{{ old('instructions', $editingQuiz?->instructions) }}</textarea></label>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px">
<label>Nilai lulus<input type="number" name="passing_score" min="0" max="100" required value="{{ old('passing_score', $editingQuiz?->passing_score ?? 70) }}"></label>
<label>Durasi (menit)<input type="number" name="duration_minutes" min="1" max="600" placeholder="Tanpa batas" value="{{ old('duration_minutes', $editingQuiz?->duration_minutes) }}"></label>
<label>Batas percobaan<input type="number" name="attempt_limit" min="1" max="100" placeholder="Tanpa batas" value="{{ old('attempt_limit', $editingQuiz?->attempt_limit) }}"></label>
</div>