document.addEventListener('DOMContentLoaded', () => {
    const base = (window.APP_BASE || '').replace(/\/$/, '');
    const u = (p) => (p.startsWith('/') ? (base + p) : (base + '/' + p));

    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarClose');

    toggle?.addEventListener('click', () => sidebar?.classList.add('open'));
    closeBtn?.addEventListener('click', () => sidebar?.classList.remove('open'));

    document.querySelectorAll('[data-copy]').forEach(btn => {
        btn.addEventListener('click', () => {
            const text = btn.getAttribute('data-copy') || '';
            navigator.clipboard?.writeText(text).then(() => alert('Copied!'));
        });
    });

    // Question Builder
    const questionList = document.getElementById('questionList');
    const addQuestion = document.getElementById('addQuestion');
    addQuestion?.addEventListener('click', () => addQuestionCard());

    function addQuestionCard() {
        const wrapper = document.createElement('div');
        wrapper.className = 'question-card';
        wrapper.innerHTML = `
            <label>Question Text
                <input type="text" name="question_text[]" required>
            </label>
            <label>Type
                <select name="question_type[]">
                    <option value="mcq">Multiple Choice</option>
                    <option value="checkbox">Checkbox</option>
                    <option value="likert">Likert (1-5)</option>
                    <option value="text">Short Text</option>
                    <option value="longtext">Long Text</option>
                </select>
            </label>
            <label>Options (comma separated, used for MCQ/Checkbox/Likert)
                <input type="text" name="question_options[]">
            </label>
            <label><input type="checkbox" name="question_required[]" value="1"> Required</label>
            <div class="question-actions">
                <button type="button" class="btn ghost" data-delete>Delete</button>
            </div>
        `;
        wrapper.querySelector('[data-delete]')?.addEventListener('click', () => wrapper.remove());
        questionList?.appendChild(wrapper);
    }

    // Submit survey builder
    const surveyForm = document.getElementById('surveyForm');
    surveyForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = new FormData(surveyForm);
        const payload = {
            csrf_token: data.get('csrf_token'),
            title: data.get('title'),
            description: data.get('description'),
            open_at: data.get('open_at'),
            close_at: data.get('close_at'),
            target_role: data.get('target_role'),
            survey_type: data.get('survey_type'),
            is_anonymous: data.get('is_anonymous') ? 1 : 0,
            questions: []
        };
        const texts = data.getAll('question_text[]');
        const types = data.getAll('question_type[]');
        const opts = data.getAll('question_options[]');
        const reqs = data.getAll('question_required[]');
        texts.forEach((text, idx) => {
            payload.questions.push({
                text,
                type: types[idx],
                options: (opts[idx] || '').split(',').map(o => o.trim()).filter(Boolean),
                required: !!reqs[idx]
            });
        });

        const res = await fetch(u('/api/create_survey.php'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        alert(json.message || 'Saved.');
        if (json.success) window.location.href = u('/surveys.php');
    });

    // Analytics chart
    const analyticsSelect = document.getElementById('analyticsSurvey');
    if (analyticsSelect) {
        analyticsSelect.addEventListener('change', loadAnalytics);
        loadAnalytics();
    }
    async function loadAnalytics() {
        const surveyId = analyticsSelect.value;
        const res = await fetch(u(`/api/analytics.php?survey_id=${surveyId}`));
        const json = await res.json();
        renderAnalytics(json);
    }
    let chart;
    function renderAnalytics(data) {
        const ctx = document.getElementById('chartResponses');
        if (!ctx) return;
        chart?.destroy();
        chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels || [],
                datasets: [{
                    label: 'Responses',
                    data: data.counts || [],
                    backgroundColor: '#1e40af'
                }]
            }
        });
        const table = document.getElementById('analyticsTable');
        if (table) {
            table.innerHTML = (data.rows || []).map(row => `
                <div class="table__row" style="grid-template-columns: 2fr 1fr 1fr;">
                    <span>${row.question}</span>
                    <span>${row.avg}</span>
                    <span>${row.count}</span>
                </div>
            `).join('');
        }
    }

    // Save draft locally on survey page
    const saveDraftBtn = document.querySelector('[data-save-draft]');
    const surveyFormEl = document.querySelector('form[action*="api/submit_response.php"]');
    if (saveDraftBtn && surveyFormEl) {
        const key = 'draft-' + (surveyFormEl.querySelector('[name="survey_id"]')?.value || 'unknown');
        const stored = localStorage.getItem(key);
        if (stored) {
            try {
                const entries = JSON.parse(stored);
                entries.forEach(([name, value]) => {
                    const field = surveyFormEl.querySelector(`[name="${name}"]`);
                    if (!field) return;
                    if (field.type === 'checkbox') {
                        field.checked = Array.isArray(value) ? value.includes(field.value) : !!value;
                    } else if (field.type === 'radio') {
                        const radio = surveyFormEl.querySelector(`input[name="${name}"][value="${value}"]`);
                        if (radio) radio.checked = true;
                    } else {
                        field.value = value;
                    }
                });
            } catch (e) {
                console.warn('Draft parse failed', e);
            }
        }
        saveDraftBtn.addEventListener('click', () => {
            const data = new FormData(surveyFormEl);
            const arr = Array.from(data.entries());
            localStorage.setItem(key, JSON.stringify(arr));
            alert('Draft saved locally.');
        });
    }

    // Approve/reject users
    document.querySelectorAll('[data-approve-user]').forEach(btn => {
        btn.addEventListener('click', () => updateUser(btn.dataset.approveUser, 'approve'));
    });
    document.querySelectorAll('[data-reject-user]').forEach(btn => {
        btn.addEventListener('click', () => updateUser(btn.dataset.rejectUser, 'reject'));
    });
    async function updateUser(id, action) {
        const res = await fetch(u('/api/approve_user.php'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action, user_id: id })
        });
        const json = await res.json();
        alert(json.message || 'Updated');
        if (json.success) location.reload();
    }

    // Create teacher (admin)
    const createTeacherForm = document.getElementById('createTeacherForm');
    if (createTeacherForm) {
        createTeacherForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = new FormData(createTeacherForm);
            const payload = {
                name: data.get('name'),
                email: data.get('email'),
                program: data.get('program'),
            };
            if (!payload.name || !payload.email || !payload.program) {
                alert('Please fill in all fields.');
                return;
            }
            const res = await fetch(u('/api/create_teacher.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!json.success) {
                alert(json.message || 'Could not create teacher.');
                return;
            }
            alert(`Teacher created.\nTemporary password: ${json.tempPassword}`);
            createTeacherForm.reset();
        });
    }

    // Registration form validation (ensure program selected)
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            const programSelect = registerForm.querySelector('select[name="program"]');
            if (programSelect && !programSelect.value) {
                e.preventDefault();
                alert('Please select your program.');
                programSelect.focus();
            }
        });
    }
});
