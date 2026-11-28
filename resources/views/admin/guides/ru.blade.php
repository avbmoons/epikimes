<div class="guide">
  <div class="guide-block">
    <div class="guide-title-block">
      <p class="guide-title">Инструкции для администратора</p>
    </div>
    <div class="guide-content-block">
      {{-- <details name="faq" open> --}}
        {{-- Общая информация  ---}}
      <details name="faq" >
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
        </div>
      </details>
      {{-- ВАЖНО!!!  ---}}
      <details name="faq" >
        <summary style="color: orange;">ВАЖНО!!!</summary>
        <div class="content-about">          
          <p class="text-about brown"><strong>1 - про язык сайта</strong>&nbsp;&#8594;&nbsp;  </p>
          <p class="text-about brown">&#9679;&emsp;Базовый язык сайта – английский, то есть база данных, в том числе описания Категорий и объектов "Каталога" работ, ведется на этом языке.</p>
          <p class="text-about brown">&#9679;&emsp;В этой версии сайта можно переключить интерфейс сайта на русский язык, а также настроить приветственные тексты на русском, но объекты работ в "Каталоге" пока не переводятся.</p>
          <p class="text-about brown">&#9679;&emsp;Можно описывать объекты на русском, но это значит, что и в английском варианте сайта, объекты "Каталога" будут показываться на русском языке.</p>
          <p class="text-about brown"><strong>2 - про статусы</strong>&nbsp;&#8594;&nbsp; </p>
          <p class="text-about brown">&#9679;&emsp;Аналогично для статусов "Категорий" -  статуса "ACTIVE" ("активный") категория и её объекты показываются в каталоге, а если статус "DRAFT" ("черновик"), то скрыты для всеобщего обозрения и с ними работаешь только ты - админ.</p>
          <p class="text-about brown ">&#9679;&emsp;В "Каталоге" на сайте будут отображаться только те объекты, для которых ты настроишь статус "ACTIVE" ("активный").</p>
          <p class="text-about brown">&#9679;&emsp;Поэтому, если ты не хочешь показывать всем объект, но хочешь, чтобы он был в каталоге, например, для доработки, то поставь ему статус "DRAFT" ("черновик").</p>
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
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;график "Сообщения" ("Mails"), показывает распределение сообщений от пользователей, зарегистрированных на сайте, по статусам ( активное или закрытое). Также можно посмотреть количество сообщений по статусу.</p>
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
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Поиск по слову или фразе в названии, в описание, по статусу, по дате последнего изменения. Введи частично или полностью то, что надо найти, нажми &#128269;&#65038; («лупа») и таблице увидишь результаты. Для очистки поля поиска нажми &#10006; .</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Добавить категорию. Нажми &#10010 ("плюс"); , откроется форма для добавления категории.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Редактировать категорию. Нажми &#128393; ("карандаш") , откроется форма для редактирования категории.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Удалить категорию. Нажми &#128465;&#65038; ("урна"), категория удалится. Удаление нужно будет подтвердить в окошке с вопросом.</p>
        </div>
        {{-- Категории. Добавление категории  ---}}
        <details name="faq-sub">
          <summary>Добавление категории</summary>
          <div class="content-about">
            <p class="text-about">Для добавления категории заполни и сохрани эту форму.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_02-1_Categories_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название". Название. Введи название новой категории. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание". Введи описание новой категории. Это поле не обязательное, то есть можешь оставить пустым.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Статус". Установи статус новой категории. Советую оставить установленный по умолчанию “Draft” («черновик»), пока ты не заполнишь новую категорию объектами. Потом сменишь на “Active” («активный») и новая категория вместе с твоими объектами будет показываться на сайте в каталоге</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани новую категорию и закрой форму добавления. Ты вернешься к списку категорий в Админ-панели и в списке увидишь только что добавленную категорию хобби.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Очистить". Если хочешь очистить поля формы, то нажми эту кнопку.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал добавлять новую категорию, то нажми эту кнопку. Ты вернешься к списку категорий в Админ-панели и в списке новой категории не будет.</p>
          </div>
        </details>
        {{-- Категории. Изменение категории  ---}}
        <details name="faq-sub">
          <summary>Изменение категории</summary>
          <div class="content-about">
            <p class="text-about">Для изменения категории из списка внеси изменения  и сохрани эту форму.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_02-2_Categories_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название". Здесь можешь изменить название категории.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание". Здесь можешь изменить описание категории.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"ID#". Это уникальный номер твоей категории, он показан для информации, изменить этот номер ты не сможешь</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Статус". Здесь можешь изменить статус категории, например, установить “Active” («активный»), чтобы эта категория и её объекты отображались на сайте в каталоге.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани внесенные изменения и закрой форму редактирования.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал вносить изменения, то нажми эту кнопку.</p>
          </div>
        </details>
      </details>
      {{-- Цвета  ---}}
      <details name="faq" >
        <summary>Цвета</summary>
        <div class="content-about">
          <p class="text-about">На странице "Цвета" показан список цветов, которые ты используешь в своих работах. Ты можешь добавить новые, а также внести изменения в уже существующие.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_03_Colors.png')}}"
              alt="admin-colors"
            />
          <p class="text-about">Вот описание элементов страницы "Цвета":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Поиск по слову или фразе в названии цвета, в описании, по дате последнего изменения. Введи частично или полностью то, что надо найти, нажми &#128269;&#65038; («лупа») и таблице увидишь результаты. Для очистки поля поиска нажми &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Добавить цвет. Нажми &#10010 («плюс»); , откроется форма для добавления цвета.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Редактировать цвет. Нажми &#128393 («карандаш»); , откроется форма для редактирования цвета.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Удалить цвет. Нажми &#128465;&#65038; («урна»), цвет удалится. Удаление нужно будет подтвердить в окошке с вопросом.</p>
        </div>
        {{-- Цвета. Добавление цвета  ---}}
        <details name="faq-sub">
          <summary>Добавление цвета</summary>
          <div class="content-about">
            <p class="text-about">Для добавления нового цвета заполни и сохрани эту форму:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_03-1_Colors_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название". Введи название нового цвета. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание". Введи описание нового цвета. Если ты хочешь, чтобы в описании показывался квадратик, окрашенный в этот цвет, то в описании укажи цвет в формате HEX. Это поле не обязательное, то есть можешь оставить пустым.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани новый цвет и закрой форму добавления. Ты вернешься к списку цветов в Админ-панели и в списке увидишь только что добавленный цвет.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Очистить". Если хочешь очистить поля формы, то нажми эту кнопку.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал добавлять новый цвет, то нажми эту кнопку. Ты вернешься к списку цветов в Админ-панели и в списке нового цвета не будет.</p>
          </div>
        </details>
        {{-- Цвета. Изменение цвета  ---}}
        <details name="faq-sub">
          <summary>Изменение цвета</summary>
          <div class="content-about">
            <p class="text-about">Для изменения цвета из списка внеси изменения и сохрани эту форму:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_03-2_Colors_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название". Здесь можешь изменить название цвета.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Описание". Здесь можешь изменить описание цвета.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"ID#". Это уникальный номер цвета в списке, он показан для информации, изменить этот номер ты не сможешь.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани внесенные изменения и закрой форму редактирования.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал вносить изменения, то нажми эту кнопку.</p>
          </div>
        </details>
      </details>
      {{-- Каталог  ---}}
      <details name="faq" >
        <summary>Каталог</summary>
        <div class="content-about">
          <p class="text-about">На странице "Каталог" показан список  объектов каталога - это твои работы. Ты можешь поместить в каталог новые работы, а также внести изменения в уже существующие в каталоге объекты.</p>
          <p class="text-about">Если ты хочешь добавить в каталог работы какой-нибудь новой категории, то сначала создай эту категорию (см. раздел «Категории»), а потом добавляй в неё объекты.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_04_Catalog.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Вот описание элементов страницы "Каталог":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Поиск по слову или фразе в названии объекта, в описании, по статусу, по дате последнего изменения, а также по значению цены, года, по размеру (вводи для поиска в таком формате, как ты описываешь размеры), по обозначению «Палитры» (“monochrome”, “multicolor”). Введи частично или полностью то, что надо найти, нажми &#128269;&#65038; («лупа») и таблице увидишь результаты. Для очистки поля поиска нажми &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Добавить объект". Добавить объект. Нажми &#10010 («плюс»); , откроется форма для добавления объекта.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Редактировать объект". Редактировать объект. Нажми &#128393 («карандаш»); , откроется форма для редактирования объекта.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Удалить объект". Нажми &#128465;&#65038; («урна»), объект удалится. Удаление нужно будет подтвердить в окошке с вопросом.</p>
        </div>
        {{-- Каталог. Добавление объекта  ---}}
        <details name="faq-sub">
          <summary>Добавление объекта</summary>
          <div class="content-about">
            <p class="text-about">Для добавления нового объекта какой-нибудь категории хобби в каталог заполни и сохрани эту форму:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_04-1_Catalog_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Изображение. Выбрать файл". Здесь ты можешь прикрепить к новому объекту его изображение. Если нажмешь на кнопку «Выбрать файл», то откроется диалог выбора файла с твоего компьютера. Выбери файл с изображением объекта. Можно прикрепить файлы в форматах png, jpg, jpeg, gif. Это действие не обязательное, то есть ты можешь не добавлять изображение к объекту.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Название". Введи название нового объекта. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Описание". Введи описание нового объекта. Это поле не обязательное, то есть можешь оставить пустым.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Категория". Выбери категорию объекта из выпадающего списка. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Цвета". Выбери хотя бы один цвет, который ты использовал при создании своей работы. Ты можешь выбрать несколько цветов, характерных для объекта.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Размеры". Укажи размеры объекта, если считаешь это необходимым. Это поле не обязательное, то есть можешь оставить пустым.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Год". Укажи год создания объекта. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Цена". Здесь можешь указать стоимость объекта для продажи. Это не обязательно и, кроме того, это поле ты сможешь скрыть, и оно не будет показываться для объектов к каталоге на сайте.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Валюта". Если ты указал стоимость объекта, то здесь укажи, в какой валюте. Доступен выбор четырёх валют: Армянский драм, Доллар США, Евро и Рубль РФ.</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"Статус". Установи статус нового объекта. Если категория нового объекта активная (у неё статус “Active”) и ты хочешь, чтобы новый объект сразу показывался в каталоге на сайте, то установи статус “Active” («активный»).</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"Палитра". Выбери тип палитры нового объекта – “monochrome” («одноцветный») или “multicolor” («многоцветный»).</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"Новый". Если ты хочешь, чтобы объект показывался на Главной странице сайта в разделе «Новые работы», то установи эту галочку.</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани новый объект и закрой форму добавления. Ты вернешься к списку объектов в разделе «Каталог» в Админ-панели и в списке увидишь только что добавленный объект.</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"Очистить". Если хочешь очистить поля формы, то нажми эту кнопку.</p>
            <p class="text-about"><strong class="el-marker">15</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал добавлять новый объект, то нажми эту кнопку. Ты вернешься к списку объектов в разделе «Каталог» в Админ-панели и в списке нового объекта не будет.</p>
          </div>
        </details>
        {{-- Каталог. Изменение объекта  ---}}
        <details name="faq-sub">
          <summary>Изменение объекта</summary>
          <div class="content-about">
            <p class="text-about">Для изменения данных объекта каталога внеси изменения и сохрани эту форму</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_04-2_Catalog_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Заменить изображение. Выбрать файл". Здесь ты можешь заменить уже прикрепленный файл или прикрепить новый, если раньше файла изображения не было. Если нажмешь на кнопку «Выбрать файл», то откроется диалог выбора файла с твоего компьютера. Выбери файл с изображением объекта. Можно прикрепить файлы в форматах png, jpg, jpeg, gif. Старый файл останется в хранилище изображений.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Название". Здесь ты можешь изменить название объекта.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Описание". Здесь ты можешь изменить описание объекта.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Категория". Здесь ты можешь изменить категорию объекта из выпадающего списка. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Цвета". Здесь ты можешь изменить цвет или цвета объекта.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Размеры". Здесь ты можешь изменить размеры объекта.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Год". Здесь ты можешь изменить год создания объекта.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Цена". Здесь можешь изменить стоимость объекта.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Валюта". Здесь ты можешь изменить валюту стоимости объекта. Доступен выбор четырёх валют: Армянский драм, Доллар США, Евро и Рубль РФ.</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"Статус". Здесь ты можешь изменить статус объекта. Если категория нового объекта активная (у неё статус “Active”) и ты хочешь, чтобы объект показывался в каталоге на сайте, то установи статус “Active” («активный»).</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"Палитра". Здесь можно изменить тип палитры объекта – “monochrome” («одноцветный») или “multicolor” («многоцветный»).</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"Новый". Здесь можно изменить условие показа объекта на Главной странице сайта в разделе «Новые работы».</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани изменения и закрой форму изменения данных. Ты вернешься к списку объектов в разделе «Каталог» в Админ-панели.</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал вносить изменения в данные объекта, то нажми эту кнопку. Ты вернешься к списку объектов в разделе «Каталог» в Админ-панели.</p>
          </div>
        </details>
      </details>
      {{-- Элементы страниц  ---}}
      <details name="faq" >
        <summary>Элементы страниц</summary>
        <div class="content-about">
          <p class="text-about">В разделе "Элементы страниц" показан список элементов страниц сайта, для которых ты можешь настроить контент - изменить текст, цвет, заменить картинку.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_05_Pages_elements.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Вот описание раздела "Элементы страниц":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Поиск по слову или фразе в названии страницы, на которой расположен элемент, в контенте элемента, по статусу видимости, по дате последнего изменения. Введи частично или полностью то, что надо найти, нажми &#128269;&#65038; («лупа») и таблице увидишь результаты. Для очистки поля поиска нажми &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Редактировать элемент. Нажми &#128393; («карандаш»), откроется форма для редактирования элемента.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Список изменяемых элементов страниц</p>
        </div>
        {{-- Элементы страниц. Изменение элемента  ---}}
        <details name="faq-sub">
          <summary>Изменение элемента</summary>
          <div class="content-about">
            <p class="text-about">Для изменения данных выбранного элемента страницы внеси изменения и сохрани эту форму:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_05-1_Pages_Element_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Название". Здесь можно изменить текст для английской языковой локации сайта.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Название на русском языке". Здесь можно изменить текст для русской языковой локации сайта.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Цвет". Здесь можно изменить цвет текста элемента. Вводи новый цвет в формате HEX.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"ID#". Это уникальный номер элемента в списке, он дан информационно. Изменить его ты не можешь.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Страница". Это название страницы сайта, на которой расположен элемент, дано информационно. Изменить страницу ты не можешь.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Показывать на странице". Это статус видимости элемента на странице. Если ты снимешь галочку, то элемент не будет показываться на странице.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани изменения и закрой форму изменения элемента. Ты вернешься к списку элементов в разделе «Элементы страниц» в Админ-панели.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал вносить изменения в данные элемента, то нажми эту кнопку. Ты вернешься к списку элементов в разделе «Элементы страниц» в Админ-панели.</p>
            <p class="text-about">Для элементов-картинок вместо полей 1 и 2 будет кнопка «Выбрать файл». Выбери новое изображение и сохрани изменения. Твое новое изображение будет показываться на сайте.</p>
          </div>
        </details>
        {{-- Элементы страниц. Список  ---}}
        <details name="faq-sub">
          <summary>Список изменяемых элементов страниц</summary>
          <div class="content-about">
            <p class="text-about">Вот список элементов, содержание и видимость которых ты можешь менять:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_05-2_Pages_elements_List.png')}}"
              alt="admin-elements-list"
            />
            
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"title_link_catalog" - ссылка на Главной странице для перехода в Каталог</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"welcome_text" - приветственный текст на Главной странице</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"collage_img" - картинка в центре Главной страницы</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"title_new" - ссылка на раздел новых работ на Главной странице</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"title_catalog" - заголок страницы Каталог</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"left_top_img" - левая верхняя картинка на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"right_bottom_img" - правая нижняя картинка на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"title_top" - заголовок верхнего правого раздела на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"title_bottom" - заголовок нижнего левого раздела на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"text_top" - текст верхнего правого раздела на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"text_bottom" - текст нижнего левого раздела на странице О проекте</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"title_site" - заголовок сайта в верхней части всех страниц</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"copyrights_owner" - имя или ник владельца сайта (автора) в нижней части всех страниц</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"copyrights_years" - год или годы актуальности сайта</p>
            <p class="text-about"><strong class="el-marker">15</strong>&nbsp;&#8594;&nbsp;"signature_img" - картинка с подписью владельца сайта (автора) в нижней части всех страниц</p>
            <p class="text-about"><strong class="el-marker">16</strong>&nbsp;&#8594;&nbsp;"cost_field" - поля для отображения цены и валюты цены в карточках объектов каталога</p>
          </div>
        </details>
      </details>
      {{-- Очистка изображений  ---}}
      <details name="faq" >
        <summary>Очистка изображений</summary>
        <div class="content-about">
          <p class="text-about">На этой странице ты можешь посмотреть список картинок, которые находятся в хранилище, но никак не привязаны ни к объектам каталога, ни к страницам сайта. Такие картинки остаются после замены изображений в объектах каталога или в элементах страниц сайта. Если их становится очень много, то они могут «тормозить» твою работу с сайтом. Поэтому иногда надо проводить эту чистку. Для этого сначала надо выбрать картинки для удаления из списка, включив галочку, а потом нажать кнопку «Удалить выбранные файлы» и подтвердить удаление.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_06_Images_cleaner.png')}}"
              alt="admin-images-cleaner"
            />
          <p class="text-about">Вот описание элементов страницы "Очистка изображений":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;«Удалить выбранные файлы». Нажать для удаления выбранных файлов-картинок</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;«Выбрать файл для удаления». Включи галочку, если хочешь удалить файл-картинку. Можно выбрать сразу все файлы в списке, включив галочку в заголовке таблицы.</p>
        </div>
      </details>
      {{-- Пользователи  ---}}
      <details name="faq" >
        <summary>Пользователи</summary>
        <div class="content-about">
          <p class="text-about">На странице "Пользователи" показан список пользователей, зарегистрированных на сайте. Как правило, пользователи регистрируются сами, но у тебя есть возможность самому зарегистрировать пользователя, а также вносить изменения в данные уже зарегистрированных пользователей.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_07_Users.png')}}"
              alt="admin-users"
            />
          <p class="text-about">Вот описание элементов страницы "Пользователи":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Поиск по имени/нику пользователя, его e-mail, по роли – “admin” («админ») или “guest” («гость»), по дате последнего входа на сайт. Введи частично или полностью то, что надо найти, нажми &#128269;&#65038; («лупа») и таблице увидишь результаты. Для очистки поля поиска нажми &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Добавить пользователя. Нажми &#10010; («плюс»), откроется форма для добавления пользователя.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Редактировать данные пользователя. Нажми &#128393; («карандаш»), откроется форма для редактирования данных пользователя.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Удалить пользователя. Нажми &#128465;&#65038; («урна»), пользователь будет удален из списка зарегистрированных на сайте. Удаление нужно будет подтвердить в окошке с вопросом.</p>
        </div>
        {{-- Пользователи. Добавление ---}}
        <details name="faq-sub">
          <summary>Добавление пользователя</summary>
          <div class="content-about">
            <p class="text-about">Для добавления нового пользователя заполни и сохрани эту форму:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_07-1_Users_Create.png')}}"
              alt="admin-users-create"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Роль". Выбери роль пользователя на сайте - “admin” («админ») или “guest” («гость»). Это поле обязательное. По умолчанию все пользователи – «гости».</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Имя". Введи имя/ник нового пользователя. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Эл. почта". Введи e-mail адрес нового пользователя. Это поле обязательное. Адрес верифицируется при регистрации.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Пароль". Введи пароль для пользователя. Это поле обязательное. При сохранении пользователя пароль будет зашифрован. Введенный тобой пароль запомни, чтобы пользователю передать для входа на сайт.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Генерировать случайный пароль". Установить эту галочку, если ты хочешь сгенерировать пароль случайно. При сохранении данных пользователя пароль будет зашифрован. Введенный или сгенерированный пароль запомни, чтобы передать пользователю для входа на сайт.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Копировать пароль". Нажми, если ты хочешь скопировать введенный или сгенерированный пароль, чтобы запомнить его.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани нового пользователя и закрой форму добавления. Ты вернешься к списку пользователей в Админ-панели и в списке увидишь только что добавленного.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Очистить". Если хочешь очистить поля формы, то нажми эту кнопку.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал добавлять нового пользователя, то нажми эту кнопку. Ты вернешься к списку пользователей в Админ-панели и в списке нового пользователя не будет.</p>
          </div>
        </details>
        {{-- Пользователи. Изменение данных  ---}}
        <details name="faq-sub">
          <summary>Изменение данных пользователя</summary>
          <div class="content-about">
            <p class="text-about">Для изменение данных пользователя внеси изменения  и сохрани эту форму.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_07-2_Users_Edit.png')}}"
              alt="admin-users-edit"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Роль". Здесь можешь изменить роль пользователя.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"ID#". Это уникальный номер пользователя в списке, он показан для информации, изменить этот номер ты не сможешь.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Имя". Здесь можешь изменить имя/ник пользователя.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Эл. почта". Здесь можешь изменить e-mail адрес пользователя.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Пароль". Здесь можешь изменить пароль для пользователя. Новый пароль можно ввести вручную либо сгенерировать случайный пароль, установив галочку 6. Если не делать никаких действий, то пароль изменен не будет.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Генерировать случайный пароль". Установить эту галочку, если ты хочешь изменить пароль и сгенерировать его случайно. При сохранении изменений в данных пользователя пароль будет зашифрован. Введенный или сгенерированный пароль запомни, чтобы передать пользователю для входа на сайт.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Копировать пароль". Нажми, если ты хочешь скопировать введенный или сгенерированный пароль, чтобы запомнить его.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани внесенные изменения и закрой форму редактирования.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Очистить". Если хочешь очистить поля формы и заполнить их заново, то нажми эту кнопку.</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал вносить изменения, то нажми эту кнопку.</p>
          </div>
        </details>
      </details>
      {{-- Сообщения  ---}}
      <details name="faq" >
        <summary>Сообщения</summary>
        <div class="content-about">
          <p class="text-about">На странице "Сообщения" показан список сообщений от пользователей, зарегистрированных на сайте. Ты можешь посмотреть сообщения и изменить их статус на "Закрыто" ("Close").</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_08_Mails.png')}}"
              alt="admin-mails"
            />
          <p class="text-about">Вот описание элементов страницы "Сообщения":</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Поиск по слову или фразе в тексте сообщения, в имени пользователя, по статусу, по дате последнего изменения. Введи частично или полностью то, что надо найти, нажми &#128269;&#65038; («лупа») и таблице увидишь результаты. Для очистки поля поиска нажми &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Редактировать сообщение. Нажми &#128393: («карандаш»), откроется форма для редактирования сообщения.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Удалить сообщение. Нажми &#128465;&#65038; («урна»), сообщение удалится. Удаление нужно будет подтвердить в окошке с вопросом.</p>
        </div>
        {{-- Сообщения. Изменение  ---}}
        <details name="faq-sub">
          <summary>Просмотр и изменение сообщения</summary>
          <div class="content-about">
            <p class="text-about">Для изменения сообщения внеси изменения и сохрани эту форму. Эту же форму используй также для просмотра сообщения. Ты можешь изменить статус на «Закрыто» (“close”), это будет значить, что сообщение прочитано. Также ты можешь отредактировать текст сообщения, например, написать комментарий.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_08-1_Mails_Edit.png')}}"
              alt="admin-mails-edit"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Пользователь". Это имя пользователя, который прислал сообщение. Оно показано для информации.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"ID пользователя". Это уникальный номер пользователя в списке, он показан для информации.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Эл. почта". Это адрес e-mail пользователя, который прислал сообщение. Он показан для информации.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Описание". Это текст сообщения. Ты можешь внести правки (модерация) и оставить комментарий, например, «ответить». Потом по комментариям можно найти такие сообщения в общем списке.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"ID сообщения". Это уникальный номер сообщения в списке, он показан для информации.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Статус". Здесь ты можешь изменить статус сообщения. Установи статус “Close” («Закрыто»), если ты прочитал сообщение и не собираешься больше с ним работать.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Сохранить и закрыть". Сохрани изменения и закрой форму изменения сообщения. Ты вернешься к списку сообщений в разделе «Сообщения» в Админ-панели.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал вносить изменения в сообщение, то нажми эту кнопку. Ты вернешься к списку сообщений в разделе «Сообщения» в Админ-панели.</p>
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
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Поиск по слову или фразе в теме сообщения, в тексте сообщения, в имени пользователя, по дате рассылки. Введи частично или полностью то, что надо найти, нажми &#128269;&#65038; («лупа») и таблице увидишь результаты. Для очистки поля поиска нажми &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;Добавление рассылки. Нажми &#128393: («карандаш»), откроется форма для добавления рассылки.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;Очистка рассылок. Нажми эту кнопку, откроется форма для очистки рассылок.</p>
        </div>
        {{-- Рассылки. Добавление ---}}
        <details name="faq-sub">
          <summary>Добавление и отправка рассылки</summary>
          <div class="content-about">
            <p class="text-about">Для добавления и отправки новой рассылки заполни и отправь эту форму.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_09-1_Notifications_Create.png')}}"
              alt="admin-notifications-create"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;«Адреса пользователей». Выбери пользователей, хотя бы одного, которым ты хочешь отправить рассылку. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;«Выбрать всех пользователей». Если установишь эту галочку, то для рассылки будут выбраны все пользователи, зарегистрированные на сайте.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;«Тема». Введи тему рассылки. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;«Сообщение». Введи текст рассылки. Это поле обязательное.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;«Отправить и закрыть». Отправь новую рассылку и закрой форму добавления. Ты вернешься к списку рассылок в Админ-панели и в списке увидишь только что добавленную и отправленную рассылку.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Очистить". Если хочешь очистить поля формы, то нажми эту кнопку.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал добавлять новую рассылку, то нажми эту кнопку. Ты вернешься к списку рассылок в Админ-панели и в списке новой рассылки не будет.</p>
          </div>
        </details>
        {{-- Рассылки. Очистка  ---}}
        <details name="faq-sub">
          <summary>Очистка рассылок</summary>
          <div class="content-about">
            <p class="text-about">Эта форма используется для удаления рассылок из общего списка. Ты можешь выбрать рассылки, которые хочешь удалить, при помощи фильтров, посмотреть список рассылок, отобранных для удаления, и удалить выбранные рассылки.</p>
            <p class="text-about">Для формирования списка рассылок для удаления достаточно установить хотя бы один фильтр.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/ru/ru_09-2_Notifications_Cleaner.png')}}"
              alt="admin-notifications-cleaner"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"ID пользователя". Это фильтр рассылок для выбора пользователя, рассылки которому ты хочешь удалить.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Тема". Это фильтр рассылок для выбора темы рассылок, которые ты хочешь удалить.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Только на дату". Это фильтр рассылок по дате отправки для удаления.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"На дату и ранее". Это фильтр рассылок по дате отправки. Удалены будут рассылки на эту дату и ранее.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Посмотреть выбранные". Нажми эту кнопку, чтобы посмотреть список рассылок для удаления, отобранных по установленным тобой фильтрам.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Убрать фильтры". Эта кнопка для сброса установленных фильтров.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Отменить". Если ты передумал удалять рассылки, то нажми эту кнопку. Ты вернешься к списку рассылок в Админ-панели.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Удалить выбранные". Эта кнопка для удаления выбранных рассылок. После удаления ты вернешься к списку рассылок в Админ-панели. Удаленных рассылок в списке не будет.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;Список рассылок, выбранных по фильтрам для удаления. Это список рассылок, которые ты выбрал для удаления при помощи фильтров 1 - 4.</p>
          </div>
        </details>
      </details>
    </div>    
  </div>

</div>  
