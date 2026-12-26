'use strict';

const form = document.querySelector('#booking-form');
const fields = document.querySelector('#booking-fields');
const status = document.querySelector('#booking-status');
const submitLabel = document.querySelector('.submit-label');
const names = ['name', 'email', 'goal', 'level', 'comment', 'consent'];
let lastAttempt;

function showStatus(message, state) {
  status.dataset.state = state;
  status.textContent = message;
}

function showErrors(errors) {
  let first = null;
  for (const name of names) {
    const control = form.elements.namedItem(name);
    const message = errors[name] ?? '';
    const note = document.querySelector('#' + name + '-error');
    note.textContent = message;
    note.hidden = !message;
    if (message) {
      control.setAttribute('aria-invalid', 'true');
      first ??= control;
    } else {
      control.removeAttribute('aria-invalid');
    }
  }
  first?.focus();
  return first !== null;
}

function validate(values) {
  const errors = {};
  if ([...values.name].length < 2 || [...values.name].length > 80 ||
      !/^\p{L}[\p{L}\p{M} .’'-]*$/u.test(values.name)) {
    errors.name = 'Введите имя из 2–80 символов. Начните с буквы.';
  }
  if (!values.email || !form.elements.email.validity.valid ||
      values.email.length > 120 || !/@[^@]+\.[^@]+$/.test(values.email)) {
    errors.email = 'Введите адрес в формате name@example.com.';
  }
  if (!values.goal) errors.goal = 'Выберите цель занятий.';
  if (!values.level) errors.level = 'Выберите уровень или «Пока не знаю».';
  if ([...values.comment].length > 500) errors.comment = 'Сократите комментарий до 500 символов.';
  if (!values.consent) errors.consent = 'Подтвердите разрешение на сохранение данных.';
  return errors;
}

function requestKey(values) {
  const signature = JSON.stringify(values);
  if (lastAttempt?.signature !== signature) {
    const bytes = crypto.getRandomValues(new Uint8Array(16));
    const key = Array.from(bytes, byte => byte.toString(16).padStart(2, '0')).join('');
    lastAttempt = { signature, key };
  }
  return lastAttempt.key;
}

async function postApplication(values) {
  const response = await fetch(form.action, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ ...values, requestKey: requestKey(values) }),
    signal: AbortSignal.timeout(12000),
  });
  const data = await response.json();
  return { code: response.status, data };
}

document.querySelectorAll('[data-goal]').forEach(link => {
  link.addEventListener('click', () => {
    if (!fields.disabled) {
      form.elements.goal.value = link.dataset.goal;
      form.elements.goal.dispatchEvent(new Event('input', { bubbles: true }));
    }
  });
});

form.addEventListener('input', event => {
  const input = event.target;
  if (input.hasAttribute('aria-invalid')) {
    input.removeAttribute('aria-invalid');
    document.querySelector('#' + input.id + '-error').hidden = true;
  }
});

form.addEventListener('submit', async event => {
  event.preventDefault();
  if (fields.disabled) return;

  const values = {
    name: form.elements.name.value.trim(),
    email: form.elements.email.value.trim(),
    goal: form.elements.goal.value,
    level: form.elements.level.value,
    comment: form.elements.comment.value.trim(),
    consent: form.elements.consent.checked,
  };
  showStatus('', '');
  if (showErrors(validate(values))) {
    showStatus('Проверьте поля, отмеченные сообщениями.', 'error');
    return;
  }

  fields.disabled = true;
  fields.setAttribute('aria-busy', 'true');
  submitLabel.textContent = 'Отправляем…';
  showStatus('Отправляем заявку.', 'pending');

  let result;
  try {
    result = await postApplication(values);
  } catch {
    result = null;
  } finally {
    fields.disabled = false;
    fields.removeAttribute('aria-busy');
    submitLabel.textContent = 'Отправить заявку';
  }

  if ((result?.code === 201 || result?.code === 200) && Number.isInteger(result.data.id)) {
    form.reset();
    lastAttempt = undefined;
    showStatus('Заявка №' + result.data.id + ' сохранена. Время встречи согласуется отдельно.', 'success');
  } else if (result?.code === 422 && result.data.errors && showErrors(result.data.errors)) {
    showStatus('Проверьте поля, отмеченные сообщениями.', 'error');
    return;
  } else if (result?.code === 409) {
    lastAttempt = undefined;
    showStatus('Номер отправки уже использован. Нажмите «Отправить заявку» ещё раз.', 'error');
  } else {
    showStatus('Подтверждение не получено. Проверьте соединение и отправьте заявку ещё раз.', 'error');
  }
  status.focus({ preventScroll: true });
});

fields.disabled = false;
