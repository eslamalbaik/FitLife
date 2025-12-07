// Lightweight form validation utility using data-validate attributes
// Supported rules: required|string|email|integer|numeric|min:x|max:x|between:min,max|in:a,b,c|regex:^...$|confirmed:otherName

(function(){
    function qs(sel, root){ return (root||document).querySelector(sel); }
    function qsa(sel, root){ return Array.from((root||document).querySelectorAll(sel)); }

    const validators = {
        required: (v) => {
            if (v == null) return false;
            if (typeof v === 'string') return v.trim() !== '';
            if (v instanceof File) return true;
            return Boolean(v);
        },
        string: (v) => typeof v === 'string',
        email: (v) => /^(?:[^\s@]+)@(?:[^\s@]+)\.[^\s@]+$/.test(v || ''),
        integer: (v) => /^-?\d+$/.test(String(v || '')),
        numeric: (v) => /^-?\d*(?:\.\d+)?$/.test(String(v || '')),
        min: (v, n) => {
            if (validators.integer(v) || validators.numeric(v)) return Number(v) >= Number(n);
            return String(v || '').length >= Number(n);
        },
        max: (v, n) => {
            if (validators.integer(v) || validators.numeric(v)) return Number(v) <= Number(n);
            return String(v || '').length <= Number(n);
        },
        between: (v, a, b) => {
            if (validators.integer(v) || validators.numeric(v)) {
                const x = Number(v); return x >= Number(a) && x <= Number(b);
            }
            const len = String(v || '').length; return len >= Number(a) && len <= Number(b);
        },
        in: (v, ...vals) => vals.includes(String(v)),
        regex: (v, pattern) => {
            try { const r = new RegExp(pattern); return r.test(String(v || '')); } catch { return false; }
        },
        confirmed: (v, otherName, form) => {
            const other = qs(`[name="${otherName}"]`, form);
            return other ? String(v || '') === String(other.value || '') : false;
        }
    };

    function messageFor(rule, fieldName, params){
        console.log(rule, fieldName, params);
        switch(rule){
            case 'required': return `${fieldName} is required`;
            case 'string': return `${fieldName} must be a string`;
            case 'email': return `Invalid email format`;
            case 'integer': return `${fieldName} must be an integer`;
            case 'numeric': return `${fieldName} must be numeric`;
            case 'min': return `${fieldName} must be at least ${params[0]}`;
            case 'max': return `${fieldName} must be at most ${params[0]}`;
            case 'between': return `${fieldName} must be between ${params[0]} and ${params[1]}`;
            case 'in': return `${fieldName} must be one of: ${params.join(', ')}`;
            case 'regex': return `${fieldName} format is invalid`;
            case 'confirmed': return `${fieldName} does not match ${params[0]}`;
            default: return `${fieldName} is invalid`;
        }
    }

    function parseRules(ruleString){
        return (ruleString || '').split('|').map(r => r.trim()).filter(Boolean).map(r => {
            const [name, paramStr] = r.split(':');
            const params = paramStr ? paramStr.split(',').map(s => s.trim()) : [];
            return { name, params };
        });
    }

    function ensureFeedbackEl(input){
        let fb = input.parentElement && input.parentElement.querySelector('.invalid-feedback');
        if (!fb) {
            fb = document.createElement('div');
            fb.className = 'invalid-feedback';
            input.parentElement && input.parentElement.appendChild(fb);
        }
        return fb;
    }

    function fieldLabel(input){
        const name = input.getAttribute('aria-label') || input.name || input.getAttribute('placeholder') || 'This field';
        return name.replace(/_/g,' ');
    }

    function validateInput(input){
        const rulesAttr = input.getAttribute('data-validate');
        if (!rulesAttr) return { valid: true };
        const rules = parseRules(rulesAttr);

        const value = input.type === 'file' ? (input.files && input.files[0]) : input.value;
        const label = fieldLabel(input);
        for (const {name, params} of rules){
            if (name === 'confirmed') {
                const ok = validators.confirmed(value, params[0], input.form);
                if (!ok) return { valid: false, message: messageFor(name, label, params) };
                continue;
            }
            const fn = validators[name];
            if (!fn) continue;
            const ok = fn(value, ...params);
            if (!ok) return { valid: false, message: messageFor(name, label, params) };
        }
        return { valid: true };
    }

    function setInvalid(input, message){
        input.classList.add('is-invalid');
        const fb = ensureFeedbackEl(input);
        fb.textContent = message || 'Invalid input';
    }

    function clearInvalid(input){
        input.classList.remove('is-invalid');
        const fb = input.parentElement && input.parentElement.querySelector('.invalid-feedback');
        if (fb) fb.textContent = '';
    }

    function attach(form){
        if (!form) return;
        form.setAttribute('novalidate', 'novalidate');
        const inputs = qsa('[data-validate]', form);

        inputs.forEach(inp => {
            ['input', 'change', 'blur'].forEach(evt => {
                inp.addEventListener(evt, () => {
                    const res = validateInput(inp);
                    if (res.valid) clearInvalid(inp); else setInvalid(inp, res.message);
                });
            });
        });

        form.addEventListener('submit', (e) => {
            let firstInvalid = null;
            inputs.forEach(inp => {
                const res = validateInput(inp);
                if (!res.valid){
                    setInvalid(inp, res.message);
                    if (!firstInvalid) firstInvalid = inp;
                } else {
                    clearInvalid(inp);
                }
            });
            if (firstInvalid){
                e.preventDefault();
                firstInvalid.focus();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        qsa('form').forEach(attach);
    });
})();


