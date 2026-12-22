@php
    $preset = $quizPreset ?? [];
    $quizSubjects = $quizSubjects ?? collect();
    $selSubject = (string) old('subject_id', $preset['subject_id'] ?? ($quizSubjects->first()->id ?? ''));
    $presetTopics = array_map('intval', (array) ($preset['topic_ids'] ?? []));
    $selTopics = array_map('intval', (array) old('topic_ids', $presetTopics));
    $selTypes = array_map('strval', (array) old('types', ['multiple_choice', 'identification']));
    $selCount = (int) old('question_count', 10);
    $selDifficulty = (string) old('difficulty', 'medium');
    $noteId = old('note_id', $preset['note_id'] ?? '');
    $fixedSubject = (bool) ($preset['fixed_subject'] ?? false);
    $autoOpen = request()->boolean('new') || old('_form') === 'create-quiz';
    $hasSubjects = $quizSubjects->isNotEmpty();
    $selectedSubject = $quizSubjects->firstWhere('id', (int) $selSubject);
    $hasAnyTopics = $quizSubjects->contains(fn ($item) => $item->topics->isNotEmpty());
@endphp
<div class="rc-modal" data-modal="create-quiz" @if ($autoOpen) data-auto-open="true" @endif hidden>
    <div class="rc-modal-backdrop" data-modal-close></div>
    <div class="rc-modal-card rc-modal-card-wide" role="dialog" aria-modal="true" aria-labelledby="create-quiz-title">
        <div class="rc-modal-head">
            <div>
                <h2 id="create-quiz-title" class="rc-h2">New quiz</h2>
                <p class="rc-muted rc-small">Recall writes questions from your notes.</p>
            </div>
            <button type="button" class="rc-icon-btn" data-modal-close aria-label="Close">
                <x-icon name="x" />
            </button>
        </div>

        <form method="POST" action="{{ route('quizzes.store') }}" class="rc-form" data-quiz-form>
            @csrf
            <input type="hidden" name="_form" value="create-quiz">
            @if ($noteId !== '' && $noteId !== null)
                <input type="hidden" name="note_id" value="{{ $noteId }}">
            @endif

            @if (old('_form') === 'create-quiz' && $errors->any())
                <div class="rc-alert rc-alert-error" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            @if (! $hasSubjects)
                <div class="rc-alert rc-alert-info">
                    <p>Add a subject before creating a quiz. <a href="{{ route('subjects.index', ['add' => 1]) }}" class="rc-link">Add subject</a></p>
                </div>
            @endif

            <div class="rc-field">
                <label class="rc-label" for="quiz-prompt">What should the quiz cover?</label>
                <textarea class="rc-textarea" id="quiz-prompt" name="prompt" rows="3" maxlength="2000" required placeholder="e.g. Focus on photosynthesis, cellular respiration, and ATP.">{{ old('_form') === 'create-quiz' ? old('prompt') : '' }}</textarea>
            </div>

            <div class="rc-form-row">
                <div class="rc-field">
                    <label class="rc-label" for="quiz-subject">Subject</label>
                    @if ($fixedSubject && $selectedSubject)
                        <input type="hidden" name="subject_id" value="{{ $selectedSubject->id }}">
                        <div class="rc-input rc-input-static">{{ $selectedSubject->name }}</div>
                    @else
                        <select class="rc-select" id="quiz-subject" name="subject_id" required data-quiz-subject @disabled(! $hasSubjects)>
                            @foreach ($quizSubjects as $quizSubject)
                                <option value="{{ $quizSubject->id }}" @selected((string) $quizSubject->id === $selSubject)>{{ $quizSubject->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <div class="rc-field">
                    <label class="rc-label" for="quiz-title">Quiz title</label>
                    <input class="rc-input" id="quiz-title" name="title" type="text" maxlength="120" required placeholder="e.g. Photosynthesis check-in" value="{{ old('_form') === 'create-quiz' ? old('title') : '' }}">
                </div>
            </div>

            @if ($hasAnyTopics)
                <fieldset class="rc-fieldset" data-topic-fieldset>
                    <legend class="rc-label">Topics (optional)</legend>
                    @foreach ($quizSubjects as $quizSubject)
                        @if ($quizSubject->topics->isNotEmpty())
                            <div class="rc-check-grid" data-topic-group="{{ $quizSubject->id }}" @if ((string) $quizSubject->id !== $selSubject) hidden @endif>
                                @foreach ($quizSubject->topics->sortBy('name') as $quizTopic)
                                    <label class="rc-check">
                                        <input type="checkbox" name="topic_ids[]" value="{{ $quizTopic->id }}" @checked(in_array($quizTopic->id, $selTopics))>
                                        <span>{{ $quizTopic->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                    <p class="rc-muted rc-small">Leave unchecked to use all notes in the subject.</p>
                </fieldset>
            @endif

            <div class="rc-form-row">
                <fieldset class="rc-fieldset">
                    <legend class="rc-label">Question types</legend>
                    <div class="rc-choice-row">
                        <label class="rc-choice">
                            <input type="checkbox" name="types[]" value="multiple_choice" @checked(in_array('multiple_choice', $selTypes))>
                            <span>Multiple choice</span>
                        </label>
                        <label class="rc-choice">
                            <input type="checkbox" name="types[]" value="identification" @checked(in_array('identification', $selTypes))>
                            <span>Identification</span>
                        </label>
                    </div>
                </fieldset>

                <fieldset class="rc-fieldset">
                    <legend class="rc-label">Difficulty</legend>
                    <div class="rc-choice-row">
                        @foreach (['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $value => $label)
                            <label class="rc-choice">
                                <input type="radio" name="difficulty" value="{{ $value }}" @checked($selDifficulty === $value)>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>

            <fieldset class="rc-fieldset">
                <legend class="rc-label">Number of questions</legend>
                <div class="rc-choice-row">
                    @foreach ([5, 10, 15, 20] as $count)
                        <label class="rc-choice">
                            <input type="radio" name="question_count" value="{{ $count }}" @checked($selCount === $count)>
                            <span>{{ $count }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="rc-modal-actions">
                <button type="button" class="rc-btn rc-btn-ghost" data-modal-close>Cancel</button>
                <button type="submit" class="rc-btn rc-btn-primary" @disabled(! $hasSubjects)>
                    <x-icon name="sparkles" />
                    Create quiz
                </button>
            </div>
        </form>
    </div>
</div>
