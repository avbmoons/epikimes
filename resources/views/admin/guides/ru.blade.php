<div class="guide">
  <div class="guide-block">
    <div class="guide-title-block">
      <p class="guide-title">Инструкции для администратора</p>
    </div>
    <div class="guide-content-block">
      {{-- <details name="faq" open> --}}
        {{-- Общая информация  ---}}
      <details name="faq" open>
        <summary>Общая информация</summary>
        <div class="content-about">
          <p class="text-about">Привет!</p>
          <p class="text-about">На этом сайте ты можешь показать свои творческие хобби.</p>
          <p class="text-about">Для того, чтобы выложить на сайте свои работы, перейди в «Панель администратора» &nbsp;&#8594;&nbsp;&#9881;</p>
          <p class="text-about">В «Панели администратора» ты сможешь сохранить изображения и описания своих работ для показа на сайте, а также настроить отображение основных элементов сайта по своему вкусу.</p>
          <p class="text-about">Вот что надо сделать, чтобы твои работы показывались на сайте:</p>
          <p class="text-about">&emsp;&#9679;&emsp;Создать или изменить существующую «Категорию» твоего хобби, например “Epics” – это линогравюры по мотивам эпосов.</p>
          <p class="text-about">&emsp;&#9679;&emsp;Создать или изменить существующие цвета, которые ты используешь в своих работах.</p>
          <p class="text-about">&emsp;&#9679;&emsp;Создать или изменить существующие объекты твоих работ в "Каталоге" и настроить их показ на сайте.</p>
          <p class="text-about">Также ты сможешь:</p>
          <p class="text-about">&emsp;&#9679;&emsp;Изменить приветственные картинки на «Главной странице» и на странице «О проекте».</p>
          <p class="text-about">&emsp;&#9679;&emsp;Изменить приветственные тексты на странице «О проекте».</p>
          <p class="text-about">&emsp;&#9679;&emsp;Читать сообщения зарегистрированных пользователей-гостей.</p>
          <p class="text-about">&emsp;&#9679;&emsp;Делать рассылки зарегистрированным пользователям, например, о новом контенте на твоем сайте.</p>
          <p class="text-about">Дальше ты можешь посмотреть описания страниц «Панели администратора» и настроить свой сайт.</p>
          <p class="text-about brown">ВАЖНО!!! Базовый язык сайта – английский, то есть база данных, в том числе описания Категорий и объектов "Каталога" работ, ведется на этом языке. В этой версии сайта можно переключить интерфейс сайта на русский язык, а также настроить приветственные тексты на русском, но объекты работ в "Каталоге" пока не переводятся. Можно описывать объекты на русском, но это значит, что и в английском варианте сайта, объекты "Каталога" будут показываться на русском языке.</p>
        </div>
      </details>
      {{-- Старт - Статистика контента  ---}}
      <details name="faq">
        <summary>Старт&nbsp;&#8594;&nbsp;Статистика контента</summary>
        <div class="content-about">
          <p class="text-about">Страница "Статистика контента" стартовая для «Панели администратора». На ней ты можешь посмотреть диаграммы статистики контента.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_01_Start.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Вот описание элементов страницы "Статистика контента":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;график "Категории" ("Categories"), показывает какие категории твоих хобби есть на сайте и в каком статусе.</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;график "Объекты" ("Items"), показывает распределение объектов в каталоге по статусам (активный или черновик) в процентах. также можно посмотреть количество объектов по статусу, если навести мышку на соответствующею область графика.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;график "Пользователи" ("Users"), показывает распределение пользователей сайта по ролям (администратор или гость). Также можно посмотреть количество пользователей по статусу.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;график "Сообщения" ("Mails"), показывает распределение сообщений от пользователей сайта по статусам ( активное или закрытое). Также можно посмотреть количество сообщений по статусу.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;график "Сообщения" ("Mails"), показывает распределение сообщений от пользователей сайта по статусам ( активное или закрытое). Также можно посмотреть количество сообщений по статусу.</p>
          <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;график «Объекты по цветам» (“Items by colors) показывает, какие цвета ты используешь в своих работах и количество объектов по цветам.</p>
        </div>
      </details>
      {{-- Категории  ---}}
      <details name="faq" >
        <summary>Категории</summary>
        <div class="content-about">
          <p class="text-about">На странице "Категории" показан список категорий объектов каталога - это твои хобби. Ты можешь создать новые категории, а также внести изменения в уже существующие.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_02_Categories.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Вот описание элементов страницы "Категории":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;поиск</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Добавить категорию</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Редактировать категорию</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Удалить категорию</p>
        </div>
        {{-- Категории. Добавление категории  ---}}
        <details name="faq-sub">
          <summary>Добавление категории</summary>
          <div class="content-about">
            <p class="text-about">про добавление категории</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_02-1_Categories_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Статус"</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Очистить"</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
        {{-- Категории. Изменение категории  ---}}
        <details name="faq-sub">
          <summary>Изменение категории</summary>
          <div class="content-about">
            <p class="text-about">про изменение категории</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_02-2_Categories_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;ID#</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Статус"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
      </details>
      {{-- Цвета  ---}}
      <details name="faq" >
        <summary>Цвета</summary>
        <div class="content-about">
          <p class="text-about">На странице "Цвета" показан список цветов, которые ты используешь в своих работах. Ты можешь создать новые цвета, а также внести изменения в уже существующие.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_03_Colors.png')}}"
              alt="admin-colors"
            />
          <p class="text-about">Вот описание элементов страницы "Цвета":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;поиск</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;добавить цвет</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;редактировать цвет</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;удалить цвет</p>
        </div>
        {{-- Цвета. Добавление цвета  ---}}
        <details name="faq-sub">
          <summary>Добавление цвета</summary>
          <div class="content-about">
            <p class="text-about">про добавление цвета</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_03-1_Colors_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Очистить"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
        {{-- Цвета. Изменение цвета  ---}}
        <details name="faq-sub">
          <summary>Изменение цвета</summary>
          <div class="content-about">
            <p class="text-about">про изменение цвета</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_03-2_Colors_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;ID#</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
      </details>
      {{-- Каталог  ---}}
      <details name="faq" >
        <summary>Каталог</summary>
        <div class="content-about">
          <p class="text-about">На странице "Каталог" показан список  объектов каталога - это твои работы. Ты можешь поместить в каталог новые работы, а также внести изменения в уже существующие в каталоге объекты.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_04_Catalog.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Вот описание элементов страницы "Каталог":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;поиск</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Добавить объект"</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Редактировать объект"</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Удалить объект"</p>
        </div>
        {{-- Каталог. Добавление объекта  ---}}
        <details name="faq-sub">
          <summary>Добавление объекта</summary>
          <div class="content-about">
            <p class="text-about">про добавление объекта</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_04-1_Catalog_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Изображение. Выбрать файл"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Название"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Описание"</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Категория"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Цвета"</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Размеры"</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Год"</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Цена"</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Валюта"</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"Статус"</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"Палитра"</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"Новый"</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"Очистить"</p>
            <p class="text-about"><strong class="el-marker">15</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
        {{-- Каталог. Изменение объекта  ---}}
        <details name="faq-sub">
          <summary>Изменение объекта</summary>
          <div class="content-about">
            <p class="text-about">про изменение объекта</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_04-2_Catalog_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Заменить изображение. Выбрать файл"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Название"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Описание"</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Категория"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Цвета"</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Размеры"</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Год"</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Цена"</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Валюта"</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"Статус"</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"Палитра"</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"Новый"</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
      </details>
      {{-- Элементы страниц  ---}}
      <details name="faq" >
        <summary>Элементы страниц</summary>
        <div class="content-about">
          <p class="text-about">На странице "Элементы страниц" показан список элементов страниц сайта, для которых ты можешь настроить контент - изменить текст, цвет, заменить картинку.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_05_Pages_elements.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Вот описание страницы ""Элементы страниц"":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;поиск</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Редактировать элемент</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Список изменяемых элементов страниц</p>
        </div>
        {{-- Элементы страниц. Изменение элемента  ---}}
        <details name="faq-sub">
          <summary>Изменение элемента</summary>
          <div class="content-about">
            <p class="text-about">про изменение элемента</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_05-1_Pages_Element_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;ID#</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Статус"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
        {{-- Элементы страниц. Список  ---}}
        <details name="faq-sub">
          <summary>Список изменяемых элементов страниц</summary>
          <div class="content-about">
            <p class="text-about">про список элементов</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_05-2_Pages_elements_List.png')}}"
              alt="admin-elements-list"
            />
            
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"title_link_catalog" - ссылка на Главной странице для перехода в Каталог</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"welcome_text" - приветственный текст на Главной странице</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"collage_img" - картинкав центре Главной страницы</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"title_new" - ссылка на раздел новых работ на Главной странице</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"title_catalog" - заголок страницы Каталог</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"left_top_img" - правая верхняя картинка на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"right_bottom_img" - левая нижняя картинка на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"title_top" - заголовок верхнего правого раздела на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"title_bottom" - заголовок нижнего левого раздела на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"text_top" - текст верхнего правого раздела на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"text_bottom" - текст нижнего левого раздела на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"title_site" - заголовок сайта в верхней части всех страниц</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"copyrights_owner" - имя или ник владельца сайта (автора) в нижней части всех страниц всех страниц</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"copyrights_years" - год или годы актуальности сайта</p>
            <p class="text-about"><strong class="el-marker">15</strong>&nbsp;&#8594;&nbsp;"signature_img" - картинка с подписью владельца сайта (автора) в нижней части всех страниц всех страниц</p>
            <p class="text-about"><strong class="el-marker">16</strong>&nbsp;&#8594;&nbsp;"cost_field" - поля для отображения цены и валюты цены в карточках объектов каталога</p>
          </div>
        </details>
      </details>
      {{-- Очистка изображений  ---}}
      <details name="faq" >
        <summary>Очистка изображений</summary>
        <div class="content-about">
          <p class="text-about">про страницу "Очистка изображений" </p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_06_Images_cleaner.png')}}"
              alt="admin-images-cleaner"
            />
          <p class="text-about">Вот описание элементов страницы "Очистка изображений":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;удалить выбранные файлы</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;выбрать файл для удаления</p>
        </div>
      </details>
      {{-- Пользователи  ---}}
      <details name="faq" >
        <summary>Пользователи</summary>
        <div class="content-about">
          <p class="text-about">На странице "Пользователи" показан список пользователей, зарегистрированных на сайте. Ты можешь создать новых пользователей, а также внести изменения в уже существующие записи.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_07_Users.png')}}"
              alt="admin-users"
            />
          <p class="text-about">Вот описание элементов страницы "Пользователи":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;поиск</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Добавить пользователя</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Редактировать данные пользователя</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Удалить пользователя</p>
        </div>
        {{-- Пользователи. Добавление ---}}
        <details name="faq-sub">
          <summary>Добавление пользователя</summary>
          <div class="content-about">
            <p class="text-about">про добавление пользователя</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_07-1_Users_Create.png')}}"
              alt="admin-users-create"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"роль"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"имя"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"эл. почта"</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"пароль"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Очистить"</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
        {{-- Пользователи. Изменение данных  ---}}
        <details name="faq-sub">
          <summary>Изменение данных пользователя</summary>
          <div class="content-about">
            <p class="text-about">про изменение данных пользователя</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_07-2_Users_Edit.png')}}"
              alt="admin-users-edit"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Роль"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"ID#"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Имя/ник</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Эл. почта"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;Пароль</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;Генерировать случайный пароль</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Очистить"</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
      </details>
      {{-- Сообщения  ---}}
      <details name="faq" >
        <summary>Сообщения</summary>
        <div class="content-about">
          <p class="text-about">На странице "Сообщения" показан список сообщений от пользователей, зарегистрированных на сайте. Ты можешь посмотреть сообщения и изменитьих статус на "Закрыто" (Close) уже существующие записи.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_08_Mails.png')}}"
              alt="admin-mails"
            />
          <p class="text-about">Вот описание элементов страницы "Cjj,otybz":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;поиск</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;изменить сообщение</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Удалить сообщение</p>
        </div>
        {{-- Сообщения. Изменение  ---}}
        <details name="faq-sub">
          <summary>Изменение сообщения</summary>
          <div class="content-about">
            <p class="text-about">про изменение сообщения</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_08-1_Mails_Edit.png')}}"
              alt="admin-mails-edit"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Пользователь"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"ID пользователя"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Эл. почта</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Описание"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;ID сообщения</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;Статус</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
      </details>
      {{-- Рассылки  ---}}
      <details name="faq" >
        <summary>Рассылки</summary>
        <div class="content-about">
          <p class="text-about">На странице "Рассылки" показан список рассылок в адреса пользователей, зарегистрированных на сайте. Ты можешь создать и разослать новые рассылки, а также почистить список сделанных рассылок.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_09_Notifications.png')}}"
              alt="admin-notifications"
            />
          <p class="text-about">Вот описание элементов страницы "Рассылки":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;поиск</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Добавление рассылки</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Очистка рассылок</p>
        </div>
        {{-- Рассылки. Добавление ---}}
        <details name="faq-sub">
          <summary>Добавление рассылки</summary>
          <div class="content-about">
            <p class="text-about">про добавление рассылки</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_09-1_Notifications_Create.png')}}"
              alt="admin-notifications-create"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"адреса пользователей"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"выбрать всех пользователей"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"тема"</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"сообщение"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Отправить и закрыть"</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Очистить"</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Отменить"</p>
          </div>
        </details>
        {{-- Рассылки. Очистка  ---}}
        <details name="faq-sub">
          <summary>Очистка списка рассылок</summary>
          <div class="content-about">
            <p class="text-about">про очистку списка рассылок</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_09-2_Notifications_Cleaner.png')}}"
              alt="admin-notifications-cleaner"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"ID пользователя"</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Тема"</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Только на дату</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"На дату и ранее"</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;Посмотреть выбранные</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;Убрать фильтры</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;Отменить</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Удалить выбранные"</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;Список рассылок, выбранных по фильтрам для удаления</p>
          </div>
        </details>
      </details>
    </div>    
  </div>

</div>  
