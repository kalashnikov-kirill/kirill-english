<!doctype html>
<html lang="ru" id="top">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Образовательный портал английского языка Кирилла Калашникова: уроки, практика и запись.">
  <title>Kirill English • Образовательный портал</title>
  <link rel="icon" href="/assets/favicon.png" type="image/png">
  <link rel="stylesheet" href="/assets/styles.css">
  <link rel="stylesheet" href="/assets/portal.css">
  <script src="/assets/app.js" defer></script>
</head>
<body>
  <a class="skip" href="#main">К содержанию</a>
  <header class="site-header">
    <div class="wrap header-inner">
      <a class="brand" href="#top" aria-label="Kirill English, в начало"><span aria-hidden="true">kk.</span> Kirill English</a>
      <nav aria-label="Основное меню">
        <a href="#about">Подход</a>
        <a href="#lessons">Занятия</a>
        <a href="/lessons">Уроки</a>
        @auth <a href="/account">Мой кабинет</a> @else <a href="/login">Вход</a> @endauth
      </nav>
      <a class="button button-outline header-cta" href="#booking">Записаться <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#arrow-up-right"/></svg></a>
    </div>
  </header>

  <main id="main">
    <section class="wrap hero" aria-labelledby="hero-title">
      <div class="hero-copy">
        <p class="eyebrow hero-label">Образовательный портал английского языка</p>
        <h1 id="hero-title">Английский<br><em>для ваших целей</em></h1>
        <p class="hero-intro">Меня зовут Калашников Кирилл, я изучаю английский язык уже более 10 лет. Помогаю заговорить по-английски, разобраться со школьной программой и подготовиться к экзаменам, включая ОГЭ/ЕГЭ и Cambridge English.</p>
        <div class="hero-actions">
          <a class="button" href="#booking">Записаться на знакомство <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#arrow-up-right"/></svg></a>
          <a class="text-link" href="/lessons">Учебные материалы <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#arrow-down"/></svg></a>
        </div>
      </div>
      <figure class="portrait">
        <img src="/assets/kirill.webp" width="1000" height="1250" fetchpriority="high" alt="Кирилл Калашников">
        <figcaption><strong>Кирилл Калашников</strong><span class="portrait-format"><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#camera"/></svg> Индивидуально и онлайн</span></figcaption>
      </figure>
    </section>

    <section id="about" class="about section">
      <div class="wrap about-inner">
        <h2>Как проходят<br>занятия</h2>
        <div class="about-copy">
          <p>На знакомстве выясним, где вам нужен английский и что пока даётся труднее всего. По итогам предложу план занятий и вместе выберем удобный темп.</p>
          <p>На уроках разбираем короткие тексты и диалоги, тренируем речь и возвращаемся к темам, в которых возникают ошибки. После занятия остаются материалы для самостоятельной практики.</p>
        </div>
      </div>
    </section>

    <section id="lessons" class="wrap section lessons">
      <h2>Выберите направление</h2>
      <div class="lesson-list">
        <article class="lesson">
          <h3><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#conversation"/></svg><span>Разговорный английский</span></h3>
          <p>Разыграем ситуации из поездок и повседневной жизни, чтобы свободнее отвечать в разговоре.</p>
          <a href="#booking" data-goal="conversation" aria-label="Выбрать разговорный английский">Выбрать <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#arrow-up-right"/></svg></a>
        </article>
        <article class="lesson">
          <h3><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#book"/></svg><span>Школьная программа</span></h3>
          <p>Разберём темы, на которых вы остановились в школе, и потренируемся на похожих заданиях.</p>
          <a href="#booking" data-goal="school" aria-label="Выбрать школьную программу">Выбрать <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#arrow-up-right"/></svg></a>
        </article>
        <article class="lesson">
          <h3><svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#checklist"/></svg><span>Подготовка к экзамену</span></h3>
          <p>Посмотрим, какие задания входят в ваш экзамен, и составим план подготовки по разделам.</p>
          <a href="#booking" data-goal="exam" aria-label="Выбрать подготовку к экзамену">Выбрать <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#arrow-up-right"/></svg></a>
        </article>
      </div>
    </section>

    @if($lessons->isNotEmpty())
    <section class="wrap section portal-preview" aria-labelledby="materials-title">
      <div class="portal-section-head"><div><p class="eyebrow">Самостоятельная практика</p><h2 id="materials-title">Учебные материалы</h2></div><a class="button button-outline" href="/lessons">Все уроки →</a></div>
      <div class="lesson-list">
      @foreach($lessons as $lesson)
        <article class="lesson"><p class="portal-level">{{ $lesson->level }}</p><h3>{{ $lesson->title }}</h3><p>{{ $lesson->summary }}</p><a href="{{ route('lessons.show', $lesson) }}">Читать урок →</a></article>
      @endforeach
      </div>
    </section>
    @endif
    <section id="booking" class="booking section">
      <div class="wrap booking-inner">
        <div class="booking-copy">
          <h2>Запись на<br>знакомство</h2>
          <p>Оставьте почту и выберите цель. По почте можно согласовать время встречи и обсудить вопросы о занятиях.</p>
          <p class="booking-note">Заявка регистрирует обращение. Время встречи согласуется отдельно.</p>
        </div>
        <form id="booking-form" action="{{ route('applications.store') }}" method="post" novalidate>
          <noscript><p>Для отправки заявки включите JavaScript в браузере.</p></noscript>
          <fieldset id="booking-fields" disabled>
            <legend class="sr-only">Данные для записи</legend>
            <p class="form-hint">Поля со звёздочкой обязательны.</p>
            <div class="field-grid">
              <div class="field">
                <label for="name">Имя <span aria-hidden="true">*</span></label>
                <input id="name" name="name" autocomplete="given-name" required minlength="2" maxlength="80" aria-describedby="name-error">
                <span class="error" id="name-error" hidden></span>
              </div>
              <div class="field">
                <label for="email">Электронная почта <span aria-hidden="true">*</span></label>
                <input id="email" name="email" type="email" autocomplete="email" required maxlength="120" aria-describedby="email-error">
                <span class="error" id="email-error" hidden></span>
              </div>
              <div class="field">
                <label for="goal">Цель занятий <span aria-hidden="true">*</span></label>
                <select id="goal" name="goal" required aria-describedby="goal-error">
                  <option value="">Выберите цель</option>
                  <option value="conversation">Разговорный английский</option>
                  <option value="school">Школьная программа</option>
                  <option value="exam">Подготовка к экзамену</option>
                </select>
                <span class="error" id="goal-error" hidden></span>
              </div>
              <div class="field">
                <label for="level">Уровень английского <span aria-hidden="true">*</span></label>
                <select id="level" name="level" required aria-describedby="level-error">
                  <option value="">Выберите уровень</option>
                  <option value="unknown">Пока не знаю</option>
                  <option value="beginner">Начальный (A1–A2)</option>
                  <option value="intermediate">Средний (B1–B2)</option>
                  <option value="advanced">Продвинутый (C1–C2)</option>
                </select>
                <span class="error" id="level-error" hidden></span>
              </div>
              <div class="field full">
                <label for="comment">Что хотите обсудить <span class="optional">(по желанию)</span></label>
                <textarea id="comment" name="comment" rows="3" maxlength="500" aria-describedby="comment-error"></textarea>
                <span class="error" id="comment-error" hidden></span>
              </div>
            </div>
            <div class="consent">
              <label for="consent"><input id="consent" name="consent" type="checkbox" required aria-describedby="consent-error"> Разрешаю сохранить указанные данные для обработки заявки и связи по почте. *</label>
              <span class="error" id="consent-error" hidden></span>
            </div>
            <button type="submit" class="button button-light" id="submit-application">
              <span class="submit-label">Отправить заявку</span>
              <svg class="icon submit-arrow" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#arrow-up-right"/></svg>
              <svg class="icon submit-spinner" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#spinner"/></svg>
            </button>
          </fieldset>
          <p id="booking-status" class="status" role="status" tabindex="-1"></p>
        </form>
      </div>
    </section>

    <section id="faq" class="wrap section faq">
      <h2>Вопросы перед записью</h2>
      <div class="questions">
        <details>
          <summary>Нужно ли заранее знать свой уровень? <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#plus"/></svg></summary>
          <p>В форме есть вариант «Пока не знаю». На знакомстве подберём несколько заданий, чтобы определить, с чего начать.</p>
        </details>
        <details>
          <summary>Что нужно для онлайн-урока? <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#plus"/></svg></summary>
          <p>Подойдёт компьютер или планшет с микрофоном и стабильным интернетом. Платформу для видеосвязи согласуем заранее.</p>
        </details>
        <details>
          <summary>Когда я узнаю время и стоимость занятия? <svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons.svg#plus"/></svg></summary>
          <p>Формат, стоимость и расписание обсуждаются по почте после заявки.</p>
        </details>
      </div>
    </section>
  </main>

  <footer>
    <div class="wrap footer-inner">
      <a class="brand" href="#top" aria-label="Kirill English, в начало"><span aria-hidden="true">kk.</span> Kirill English</a>
      <p>Учебный проект • Калашников Кирилл, ПРИ-О-23/1. <a href="/admin">Администрирование</a></p>
    </div>
  </footer>
</body>
</html>
