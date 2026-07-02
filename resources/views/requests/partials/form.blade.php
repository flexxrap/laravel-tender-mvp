<label for="title">Title</label>
<input id="title" name="title" value="{{ old('title', $procurementRequest->title ?? '') }}" required>
@error('title')<div class="error">{{ $message }}</div>@enderror

<label for="description">Description</label>
<textarea id="description" name="description" rows="5" required>{{ old('description', $procurementRequest->description ?? '') }}</textarea>
@error('description')<div class="error">{{ $message }}</div>@enderror

<label for="budget">Budget</label>
<input id="budget" name="budget" type="number" step="0.01" min="0" value="{{ old('budget', $procurementRequest->budget ?? '') }}">
@error('budget')<div class="error">{{ $message }}</div>@enderror

<label for="deadline">Deadline</label>
<input id="deadline" name="deadline" type="date" value="{{ old('deadline', isset($procurementRequest) && $procurementRequest ? $procurementRequest->deadline->format('Y-m-d') : '') }}" required>
@error('deadline')<div class="error">{{ $message }}</div>@enderror
