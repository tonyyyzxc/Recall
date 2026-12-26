const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

const el = (tag, className = '', text = null) => {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== null && text !== undefined) node.textContent = text;
    return node;
};

const pageLabel = (start, end) => {
    if (start === null || start === undefined) {
        if (end === null || end === undefined) return 'unknown page';
        start = end;
    }
    if (end === null || end === undefined) end = start;
    return start === end ? `page ${start}` : `pages ${start}-${end}`;
};

const postJson = async (url, payload) => {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: JSON.stringify(payload),
    });

    let data = {};
    try {
        data = await response.json();
    } catch (error) {
        data = {};
    }

    if (!response.ok) {
        let message = data.message;
        if (!message && data.errors) {
            const first = Object.values(data.errors)[0];
            message = Array.isArray(first) ? first[0] : first;
        }
        throw new Error(message || 'Something went wrong. Please try again.');
    }

    return data;
};

const buildClaims = (claims) => {
    const list = el('ul', 'rc-claims');

    claims.forEach((claim) => {
        const item = el('li', 'rc-claim');
        item.appendChild(el('p', '', claim.text ?? ''));
        const cite = [claim.note, pageLabel(claim.page_start, claim.page_end)]
            .filter(Boolean)
            .join(' · ');
        if (cite) item.appendChild(el('span', 'rc-cite', cite));
        list.appendChild(item);
    });

    return list;
};

const renderAnswerContent = (data) => {
    const wrap = el('div', 'rc-answer');
    const claims = Array.isArray(data.claims) ? data.claims : [];

    if (claims.length > 0) {
        const reply = typeof data.reply === 'string' ? data.reply.trim() : '';
        if (reply !== '') wrap.appendChild(el('p', 'rc-chat-reply', reply));
        wrap.appendChild(buildClaims(claims));
    } else {
        wrap.appendChild(el('p', '', data.answer || 'Your notes do not cover this question yet.'));
    }

    return wrap;
};

const buildTypingIndicator = () => {
    const bubble = el('div', 'rc-bubble rc-bubble-ai rc-bubble-enter');
    bubble.setAttribute('role', 'status');
    const dots = el('span', 'rc-typing');
    dots.setAttribute('aria-hidden', 'true');
    for (let index = 0; index < 3; index++) {
        dots.appendChild(el('span', 'rc-typing-dot'));
    }
    bubble.appendChild(dots);
    bubble.appendChild(el('span', 'rc-sr-only', 'Recall is typing…'));
    return bubble;
};

const syncChatClear = () => {
    const clear = document.querySelector('[data-chat-clear]');
    const messages = document.querySelector('[data-chat-messages]');
    if (!clear || !messages) return;
    clear.hidden = !messages.querySelector('.rc-bubble-user');
};

const applyThemeToggle = (button) => {
    button.addEventListener('click', () => {
        const root = document.documentElement;
        const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
        root.dataset.theme = next;
        try {
            localStorage.setItem('recall-theme', next);
        } catch (error) {
            // ignore storage failures
        }
    });
};

document.querySelectorAll('[data-recall-theme-toggle]').forEach(applyThemeToggle);

/* Sidebar account menu */
document.querySelectorAll('[data-profile-menu]').forEach((menu) => {
    const trigger = menu.querySelector('[data-profile-toggle]');
    const dropup = menu.querySelector('[data-profile-dropup]');
    if (!trigger || !dropup) return;

    const setOpen = (open, returnFocus = false) => {
        menu.classList.toggle('is-open', open);
        trigger.setAttribute('aria-expanded', String(open));
        dropup.setAttribute('aria-hidden', String(!open));
        dropup.inert = !open;
        if (!open && returnFocus) trigger.focus();
    };

    trigger.addEventListener('click', () => {
        setOpen(trigger.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('click', (event) => {
        if (trigger.getAttribute('aria-expanded') === 'true' && !menu.contains(event.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
            setOpen(false, true);
        }
    });

    menu.addEventListener('focusout', (event) => {
        if (trigger.getAttribute('aria-expanded') === 'true' && !menu.contains(event.relatedTarget)) {
            setOpen(false);
        }
    });
});

const chatPanel = document.querySelector('.rc-global-chat');
const chatToggle = document.querySelector('[data-chat-toggle]');

if (chatPanel && chatToggle) {
    const setChatOpen = (open, returnFocus = false, focusInput = true) => {
        document.documentElement.classList.toggle('rc-chat-open', open);
        chatPanel.setAttribute('aria-hidden', String(!open));
        chatPanel.inert = !open;
        chatToggle.setAttribute('aria-expanded', String(open));
        chatToggle.setAttribute('aria-label', open ? 'Close Ask Recall' : 'Open Ask Recall');

        try {
            sessionStorage.setItem('recall-chat-open', String(open));
        } catch (error) {
            // Keep the chat usable if session storage is unavailable.
        }

        if (open && focusInput) {
            chatPanel.querySelector('[name="question"]')?.focus();
        } else if (returnFocus) {
            chatToggle.focus();
        }
    };

    chatToggle.addEventListener('click', () => {
        const open = chatToggle.getAttribute('aria-expanded') !== 'true';
        setChatOpen(open, !open);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && chatToggle.getAttribute('aria-expanded') === 'true') {
            setChatOpen(false, true);
        }
    });

    try {
        if (sessionStorage.getItem('recall-chat-open') === 'true') {
            setChatOpen(true, false, false);
        }
    } catch (error) {
        // The chat remains closed when session storage is unavailable.
    }

    const chatMessages = chatPanel.querySelector('[data-chat-messages]');
    const clearChat = chatPanel.querySelector('[data-chat-clear]');

    if (chatMessages && clearChat) {
        const persistent = [...chatMessages.querySelectorAll('[data-chat-persistent]')]
            .map((node) => node.cloneNode(true));

        clearChat.addEventListener('click', async () => {
            clearChat.disabled = true;

            try {
                await postJson(clearChat.dataset.endpoint, {});
                chatMessages.replaceChildren(...persistent.map((node) => node.cloneNode(true)));
                syncChatClear();
                chatPanel.querySelector('[name="question"]')?.focus();
            } catch (error) {
                const bubble = el('div', 'rc-bubble rc-bubble-error rc-bubble-enter');
                bubble.appendChild(el('p', '', error.message));
                chatMessages.appendChild(bubble);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            } finally {
                clearChat.disabled = false;
            }
        });
    }

    syncChatClear();
}

/* Modals */
const modalRoots = [...document.querySelectorAll('[data-modal]')];
let lastFocused = null;

const openModal = (name) => {
    const modal = document.querySelector(`[data-modal="${name}"]`);
    if (!modal) return;
    lastFocused = document.activeElement;
    modal.hidden = false;
    document.body.classList.add('rc-no-scroll');
    const focusable = modal.querySelector(
        'input:not([type="hidden"]):not([disabled]), textarea, select, button',
    );
    focusable?.focus();
};

const closeModal = (modal) => {
    if (!modal) return;
    modal.hidden = true;
    if (!modalRoots.some((item) => !item.hidden)) {
        document.body.classList.remove('rc-no-scroll');
    }
    lastFocused?.focus?.();
};

document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-modal-open]');
    if (opener) {
        event.preventDefault();
        openModal(opener.getAttribute('data-modal-open'));
        return;
    }

    const closer = event.target.closest('[data-modal-close]');
    if (closer) {
        closeModal(closer.closest('[data-modal]'));
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const open = modalRoots.find((modal) => !modal.hidden);
    if (open) closeModal(open);
});

const autoModal = modalRoots.find((modal) => modal.hasAttribute('data-auto-open'));
if (autoModal) openModal(autoModal.dataset.modal);

/* Bulk selection */
document.querySelectorAll('[data-bulk-bar]').forEach((bar) => {
    const group = bar.dataset.bulkBar;
    const items = [...document.querySelectorAll(`[data-select-group="${group}"]`)];
    const selectAll = bar.querySelector('[data-select-all]');
    const count = bar.querySelector('[data-bulk-count]');
    const deleteButton = bar.querySelector('[data-bulk-delete]');

    const sync = () => {
        const selected = items.filter((item) => item.checked).length;
        if (count) count.textContent = `${selected} selected`;
        if (deleteButton) deleteButton.disabled = selected === 0;
        if (selectAll) {
            selectAll.checked = selected > 0 && selected === items.length;
            selectAll.indeterminate = selected > 0 && selected < items.length;
        }
    };

    selectAll?.addEventListener('change', () => {
        items.forEach((item) => {
            item.checked = selectAll.checked;
        });
        sync();
    });
    items.forEach((item) => item.addEventListener('change', sync));
    sync();
});

/* Delete confirmation */
const confirmForm = document.querySelector('[data-confirm-form]');
if (confirmForm) {
    const confirmTitle = document.querySelector('[data-confirm-title]');
    const confirmMessage = document.querySelector('[data-confirm-message]');
    const confirmFields = confirmForm.querySelector('[data-confirm-fields]');

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-confirm-delete]');
        if (!trigger) return;

        confirmForm.action = trigger.dataset.confirmAction ?? '';
        confirmFields?.replaceChildren();

        let title = trigger.dataset.confirmTitle || 'Delete this item?';
        let message = trigger.dataset.confirmMessage || 'This cannot be undone.';
        const group = trigger.dataset.confirmBulkGroup;

        if (group) {
            const selected = [...document.querySelectorAll(`[data-select-group="${group}"]:checked`)];
            if (selected.length === 0) return;

            selected.forEach((checkbox) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = checkbox.value;
                confirmFields?.appendChild(input);
            });

            title = selected.length === 1 && trigger.dataset.confirmTitleOne
                ? trigger.dataset.confirmTitleOne
                : title.replace(':count', selected.length);
            message = selected.length === 1 && trigger.dataset.confirmMessageOne
                ? trigger.dataset.confirmMessageOne
                : message;
        }

        if (confirmTitle) confirmTitle.textContent = title;
        if (confirmMessage) confirmMessage.textContent = message;
        openModal('confirm-delete');
    });
}

/* Quiz modal subject/topic filtering */
document.querySelectorAll('[data-quiz-form]').forEach((form) => {
    const select = form.querySelector('[data-quiz-subject]');
    if (!select) return;

    const sync = () => {
        const value = select.value;
        form.querySelectorAll('[data-topic-group]').forEach((group) => {
            const active = group.getAttribute('data-topic-group') === value;
            group.hidden = !active;
            group.querySelectorAll('input').forEach((input) => {
                input.disabled = !active;
            });
        });
    };

    sync();
    select.addEventListener('change', sync);
});

/* Ask Recall (dashboard chat) */
const attachAskForm = (form) => {
    const isChat = form.dataset.chat === 'true';
    const input = form.querySelector('[name="question"]');
    const button = form.querySelector('button[type="submit"]');
    if (!input || !button) return;

    const messages = isChat ? document.querySelector('[data-chat-messages]') : null;
    const resultBox = isChat
        ? null
        : form.closest('section, aside')?.querySelector('[data-ask-result]') ??
          document.querySelector('[data-ask-result]');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const question = input.value.trim();
        if (!question) return;

        input.value = '';
        button.disabled = true;
        input.disabled = true;
        let pending = null;

        if (isChat && messages) {
            const userBubble = el('div', 'rc-bubble rc-bubble-user rc-bubble-enter');
            userBubble.appendChild(el('p', '', question));
            messages.appendChild(userBubble);
            syncChatClear();
            pending = buildTypingIndicator();
            messages.appendChild(pending);
            messages.scrollTop = messages.scrollHeight;
        } else if (resultBox) {
            resultBox.hidden = false;
            resultBox.replaceChildren();
            resultBox.appendChild(el('p', 'rc-ask-question', `You asked: ${question}`));
            pending = el('p', 'rc-muted rc-small', 'Thinking…');
            resultBox.appendChild(pending);
        }

        try {
            const data = await postJson(form.dataset.endpoint, { question });

            if (isChat && messages) {
                pending?.remove();
                const bubble = el('div', 'rc-bubble rc-bubble-ai rc-bubble-enter');
                bubble.appendChild(renderAnswerContent(data));
                messages.appendChild(bubble);
                messages.scrollTop = messages.scrollHeight;
            } else if (resultBox) {
                pending?.remove();
                resultBox.appendChild(renderAnswerContent(data));
            }
        } catch (error) {
            if (isChat && messages) {
                pending?.remove();
                const bubble = el('div', 'rc-bubble rc-bubble-error rc-bubble-enter');
                bubble.appendChild(el('p', '', error.message));
                messages.appendChild(bubble);
                messages.scrollTop = messages.scrollHeight;
            } else if (resultBox) {
                pending?.remove();
                resultBox.appendChild(el('div', 'rc-ask-error', error.message));
            }
        } finally {
            button.disabled = false;
            input.disabled = false;
            input.focus();
        }
    });
};

document.querySelectorAll('[data-ask-form]').forEach(attachAskForm);

/* Note Recall helps panel */
document.querySelectorAll('[data-note-ai]').forEach((panel) => {
    const endpoint = panel.dataset.endpoint;
    const result = panel.querySelector('[data-note-ai-result]');
    const actionButtons = [...panel.querySelectorAll('[data-note-action]')];
    const askForm = panel.querySelector('[data-note-ask]');
    const askInput = askForm?.querySelector('input[name="question"]');
    if (!result || !endpoint) return;

    const setBusy = (busy) => {
        actionButtons.forEach((button) => {
            button.disabled = busy;
        });
        askForm?.querySelectorAll('input, button').forEach((node) => {
            node.disabled = busy;
        });
    };

    const run = async (payload, label) => {
        result.hidden = false;
        result.replaceChildren();
        if (label) result.appendChild(el('p', 'rc-ask-question', label));
        const pending = el('p', 'rc-muted rc-small', 'Thinking…');
        result.appendChild(pending);
        setBusy(true);

        try {
            const data = await postJson(endpoint, payload);
            pending.remove();
            result.appendChild(renderAnswerContent(data));
        } catch (error) {
            pending.remove();
            result.appendChild(el('div', 'rc-ask-error', error.message));
        } finally {
            setBusy(false);
        }
    };

    const labels = {
        summarize: 'Summary',
        key_ideas: 'Key ideas',
        explain_simpler: 'Simpler explanation',
    };

    actionButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const action = button.dataset.noteAction;
            run({ action }, labels[action] ?? 'Recall helps');
        });
    });

    askForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        const question = askInput?.value.trim();
        if (!question) return;
        if (askInput) askInput.value = '';
        run({ action: 'ask', question }, `You asked: ${question}`);
    });
});

/* Notes upload modal */
document.querySelectorAll('[data-notes-form]').forEach((form) => {
    const input = form.querySelector('[data-notes-files]');
    const dropzone = form.querySelector('[data-dropzone]');
    const list = form.querySelector('[data-file-list]');
    const errorBox = form.querySelector('[data-file-error]');
    const submit = form.querySelector('button[type="submit"]');
    if (!input || !list || !errorBox) return;

    const maxFiles = 20;
    const maxBytes = 50 * 1024 * 1024;

    const formatSize = (bytes) => {
        if (bytes >= 1024 * 1024) {
            const mb = bytes / (1024 * 1024);
            return `${Number.isInteger(mb) ? mb : mb.toFixed(1)} MB`;
        }
        return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    };

    const validate = () => {
        const files = [...(input.files ?? [])];
        list.replaceChildren();
        errorBox.hidden = true;
        errorBox.textContent = '';
        const messages = [];
        let hasLarge = false;

        if (files.length > maxFiles) {
            messages.push(`Choose up to ${maxFiles} files at a time.`);
        }

        files.forEach((file) => {
            const tooLarge = file.size > maxBytes;
            if (tooLarge) hasLarge = true;
            const item = el('li', `rc-file-item${tooLarge ? ' is-large' : ''}`);
            item.appendChild(el('span', 'rc-file-item-name', file.name));
            item.appendChild(
                el('span', 'rc-file-status', tooLarge ? 'Too large' : formatSize(file.size)),
            );
            list.appendChild(item);
        });

        if (hasLarge) messages.push('Each file must be 50 MB or smaller.');

        if (messages.length) {
            errorBox.textContent = messages.join(' ');
            errorBox.hidden = false;
        }

        return messages.length === 0;
    };

    input.addEventListener('change', validate);

    if (dropzone) {
        ['dragenter', 'dragover'].forEach((name) => {
            dropzone.addEventListener(name, (event) => {
                event.preventDefault();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach((name) => {
            dropzone.addEventListener(name, (event) => {
                event.preventDefault();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', (event) => {
            const dropped = [...(event.dataTransfer?.files ?? [])];
            if (!dropped.length) return;
            try {
                const transfer = new DataTransfer();
                dropped.forEach((file) => transfer.items.add(file));
                input.files = transfer.files;
                validate();
            } catch (error) {
                // ignore browsers that block assigning files
            }
        });
    }

    form.addEventListener('submit', (event) => {
        if (!validate()) {
            event.preventDefault();
            return;
        }
        if (submit) {
            submit.disabled = true;
            submit.textContent = form.dataset.savingLabel || 'Uploading…';
        }
    });
});

/* Quiz session */
const quizRoot = document.querySelector('[data-quiz]');

if (quizRoot) {
    let payload = {};
    try {
        payload = JSON.parse(document.querySelector('[data-quiz-data]')?.textContent ?? '{}');
    } catch (error) {
        payload = {};
    }

    const questions = Array.isArray(payload.questions) ? payload.questions : [];
    const stage = quizRoot.querySelector('[data-quiz-stage]');
    const progressLabel = quizRoot.querySelector('[data-quiz-progress-label]');
    const progressCount = quizRoot.querySelector('[data-quiz-progress-count]');
    const progressBar = quizRoot.querySelector('[data-quiz-progress-bar]');
    const progressTrack = quizRoot.querySelector('[data-quiz-progress-track]');

    if (stage && questions.length > 0) {
        const givenAnswers = new Map();
        const startedAt = Date.now();
        let current = 0;

        const updateProgress = () => {
            const total = questions.length;
            const answered = givenAnswers.size;
            if (progressLabel) progressLabel.textContent = `Question ${current + 1} of ${total}`;
            if (progressCount) {
                progressCount.textContent = `${answered} ${answered === 1 ? 'answer' : 'answers'} given`;
            }
            const percent = Math.round((answered / total) * 100);
            if (progressBar) progressBar.style.width = `${percent}%`;
            progressTrack?.setAttribute('aria-valuenow', String(percent));
        };

        const recordAnswer = (question, answer) => {
            givenAnswers.set(question.id, answer);
            updateProgress();
        };

        const finishQuiz = () => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = quizRoot.dataset.attemptUrl;
            form.hidden = true;

            const add = (name, value) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            };

            add('_token', csrfToken());
            add(
                'duration_seconds',
                String(Math.max(0, Math.round((Date.now() - startedAt) / 1000))),
            );

            questions.forEach((question, index) => {
                add(`answers[${index}][question_id]`, String(question.id));
                add(`answers[${index}][answer]`, givenAnswers.get(question.id) ?? '');
            });

            document.body.appendChild(form);
            form.submit();
        };

        const renderQuestion = () => {
            const question = questions[current];
            stage.replaceChildren();
            updateProgress();

            const wrap = el('div', 'rc-question');
            const meta = el('div', 'rc-question-meta');
            meta.appendChild(
                el(
                    'span',
                    'rc-pill rc-pill-blue',
                    question.type === 'multiple_choice' ? 'Multiple choice' : 'Identification',
                ),
            );
            wrap.appendChild(meta);
            wrap.appendChild(el('h2', 'rc-question-text', question.question));

            const feedback = el('div', 'rc-feedback');
            feedback.hidden = true;
            feedback.setAttribute('role', 'status');

            const nextWrap = el('div', 'rc-question-actions');
            nextWrap.hidden = true;
            const nextButton = el(
                'button',
                'rc-btn rc-btn-primary',
                current === questions.length - 1 ? 'Finish quiz' : 'Next question',
            );
            nextButton.type = 'button';
            nextButton.addEventListener('click', () => {
                if (current === questions.length - 1) {
                    finishQuiz();
                } else {
                    current += 1;
                    renderQuestion();
                }
            });
            nextWrap.appendChild(nextButton);

            let answered = false;
            let busy = false;

            const showFeedback = (result, forceError = false) => {
                feedback.hidden = false;
                const isNear = Boolean(result.near_miss) && !result.correct;
                const state = forceError
                    ? 'is-wrong'
                    : result.correct
                      ? 'is-correct'
                      : isNear
                        ? 'is-near'
                        : 'is-wrong';
                feedback.className = `rc-feedback ${state}`;
                feedback.textContent =
                    result.feedback || (result.correct ? 'Correct.' : 'Not quite.');
            };

            const showNext = () => {
                nextWrap.hidden = false;
                nextButton.focus();
            };

            const checkAnswer = async (given) =>
                postJson(quizRoot.dataset.checkUrl, {
                    question_id: question.id,
                    answer: given,
                });

            if (question.type === 'multiple_choice') {
                const optionsWrap = el('div', 'rc-options');
                const buttons = (question.options ?? []).map((option, index) => {
                    const button = el('button', 'rc-option');
                    button.type = 'button';
                    button.appendChild(
                        el('span', 'rc-option-letter', String.fromCharCode(65 + index)),
                    );
                    button.appendChild(el('span', 'rc-option-text', String(option)));
                    button.addEventListener('click', async () => {
                        if (answered || busy) return;
                        busy = true;
                        buttons.forEach((item) => {
                            item.disabled = true;
                        });

                        try {
                            const result = await checkAnswer(String(option));
                            answered = true;
                            const correct = String(result.correct_answer ?? question.correct_answer);
                            buttons.forEach((item) => {
                                const text = item.querySelector('.rc-option-text')?.textContent ?? '';
                                if (text === correct) {
                                    item.classList.add('is-correct');
                                } else if (text === String(option)) {
                                    item.classList.add('is-wrong');
                                } else {
                                    item.classList.add('is-dim');
                                }
                            });
                            recordAnswer(question, String(option));
                            showFeedback(result);
                            showNext();
                        } catch (error) {
                            busy = false;
                            buttons.forEach((item) => {
                                item.disabled = false;
                            });
                            showFeedback({ correct: false, feedback: error.message }, true);
                        }
                    });
                    optionsWrap.appendChild(button);
                    return button;
                });

                wrap.appendChild(optionsWrap);
                wrap.appendChild(feedback);
                wrap.appendChild(nextWrap);
            } else {
                const idForm = el('form', 'rc-id-form');
                const idInput = el('input', 'rc-input');
                idInput.type = 'text';
                idInput.placeholder = 'Type your answer…';
                idInput.autocomplete = 'off';
                idInput.maxLength = 5000;
                idInput.setAttribute('aria-label', 'Your answer');
                const checkButton = el('button', 'rc-btn rc-btn-primary', 'Check');
                checkButton.type = 'submit';
                idForm.appendChild(idInput);
                idForm.appendChild(checkButton);

                const tools = el('div', 'rc-quiz-tools');
                const hintBlock = el('div', 'rc-hint');
                hintBlock.hidden = true;

                if (question.hint) {
                    hintBlock.textContent = `Hint: ${question.hint}`;
                    const hintButton = el('button', 'rc-chip', 'Hint');
                    hintButton.type = 'button';
                    hintButton.addEventListener('click', () => {
                        hintBlock.hidden = !hintBlock.hidden;
                    });
                    tools.appendChild(hintButton);
                }

                const revealButton = el('button', 'rc-chip', 'Show answer');
                revealButton.type = 'button';
                revealButton.addEventListener('click', () => {
                    if (answered || busy) return;
                    answered = true;
                    recordAnswer(question, '');
                    idInput.disabled = true;
                    checkButton.disabled = true;
                    revealButton.disabled = true;
                    hintBlock.hidden = true;
                    showFeedback({
                        correct: false,
                        feedback:
                            `Answer: ${question.correct_answer}` +
                            (question.explanation ? ` ${question.explanation}` : ''),
                    });
                    showNext();
                });
                tools.appendChild(revealButton);

                idForm.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    if (answered || busy) return;
                    const given = idInput.value.trim();
                    if (!given) {
                        idInput.focus();
                        return;
                    }

                    busy = true;
                    checkButton.disabled = true;
                    idInput.disabled = true;

                    try {
                        const result = await checkAnswer(given);
                        answered = true;
                        revealButton.disabled = true;
                        if (question.hint) tools.querySelector('.rc-chip')?.setAttribute('disabled', '');
                        hintBlock.hidden = true;
                        recordAnswer(question, given);
                        showFeedback(result);
                        showNext();
                    } catch (error) {
                        busy = false;
                        checkButton.disabled = false;
                        idInput.disabled = false;
                        showFeedback({ correct: false, feedback: error.message }, true);
                    }
                });

                wrap.appendChild(idForm);
                wrap.appendChild(tools);
                wrap.appendChild(hintBlock);
                wrap.appendChild(feedback);
                wrap.appendChild(nextWrap);
                setTimeout(() => idInput.focus(), 0);
            }

            stage.appendChild(wrap);
        };

        renderQuestion();
    }
}
