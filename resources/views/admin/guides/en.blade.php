<div class="guide">
  <div class="guide-block">
    <div class="guide-title-block">
      <p class="guide-title">Guides for Admin</p>
      <p class="remark">Also, you can read this Guides on Russian. Click RU on the header</p>
    </div>
    <div class="guide-content-block">
      {{-- <details name="faq" open> --}}
        {{-- General information  ---}}
      <details name="faq" >
        <summary>General information</summary>
        <div class="content-about">
          <p class="text-about">Hi!</p>
          <p class="text-about">You can showcase your creative hobbies on this website.</p>
          <p class="text-about">Go to the “Admin Panel” to post your work on the website. &nbsp;&#8594;&nbsp;&#9881;</p>
          <p class="text-about">In the “Admin Panel,” you can save images and descriptions of your works for display on the website, as well as customize the display of the main website elements to suit your preferences.</p>
          <p class="text-about">Here’s what you need to do to have your work displayed on the website:</p>
          <p class="text-about">&emsp;&#9679;&emsp;Create or modify an existing “Category” for your hobby, for example, “Epics” – these are linocut prints based on epics.</p>
          <p class="text-about">&emsp;&#9679;&emsp;Create or modify the existing colors you use in your work.</p>
          <p class="text-about">&emsp;&#9679;&emsp;Create or modify existing objects of your works in the “Catalog” and configure their display on the website.</p>
          <p class="text-about">You will also be able to:</p>
          <p class="text-about">&emsp;&#9679;&emsp;Change the welcome images on the “Home Page” and the “About" page.</p>
          <p class="text-about">&emsp;&#9679;&emsp;Change the welcome texts on the “About” page.</p>
          <p class="text-about">&emsp;&#9679;&emsp;Read messages from registered guest users.</p>
          <p class="text-about">&emsp;&#9679;&emsp;Send notifications to registered users, for example, about new content on your website.</p>
          <p class="text-about">Next, you can view the descriptions of the pages in the “Admin Panel” and set up your website.</p>
        </div>
      </details>
      {{-- IMPORTANT!!!  ---}}
      <details name="faq" >
        <summary style="color: orange;">IMPORTANT!!!</summary>
        <div class="content-about">          
          <p class="text-about brown"><strong>1 - about the site’s language</strong>&nbsp;&#8594;&nbsp;</p>
          <p class="text-about brown">&#9679;&emsp;The website’s primary language is English, meaning that the website interface upon loading is in English, and the database content is primarily in English.</p>
          <p class="text-about brown">&#9679;&emsp;There is localization into Russian.</p>
          <p class="text-about brown">&#9679;&emsp;You can switch the website to the Russian interface. To do this, click “RU” in the top right corner of any page.</p>
          <p class="text-about brown">&#9679;&emsp;To ensure that the names of the Catalog objects and their descriptions are displayed in Russian, you need to enter the corresponding text in Russian when creating or modifying objects, their categories, and colors in the relevant sections of the Administrator panel.</p>
          <p class="text-about brown"><strong>2 - about statuses</strong>&nbsp;&#8594;&nbsp;</p>
          <p class="text-about brown">&#9679;&emsp;The catalog on the site will display only those objects for which the status "Active" is set, and the category of these objects also has the status "Active".</p>
          <p class="text-about brown">&#9679;&emsp;Therefore, if you don't want to show everyone an object, or even the entire category of objects, but you need them to work with the site (for example, you're just preparing objects for posting on the site), then set the object's status to "Draft".</p>
          <p class="text-about brown">&#9679;&emsp;Category statuses are configured in the Categories section, and object statuses are configured in the Catalog section in the Administrator panel.</p>
          <p class="text-about brown"><strong>3 - about file uploads</strong>&nbsp;&#8594;&nbsp; </p>
          <p class="text-about brown ">&#9679;&emsp;When creating or editing catalog items, you will upload files containing their images.</p>
          <p class="text-about brown ">&#9679;&emsp;You can upload files in the following formats: jpeg, png, jpg, gif, webp, pdf.</p>
          <p class="text-about brown ">&#9679;&emsp;The file size must not exceed 5 megabytes (5120 kilobytes).</p>
          <p class="text-about brown"><strong>4 - about sorting in lists</strong>&nbsp;&#8594;&nbsp; </p>
          <p class="text-about brown ">&#9679;&emsp;All the lists you see on the website in the Catalog and in the tables in the Admin panel can be sorted.</p>
          <p class="text-about brown ">&#9679;&emsp;There are universal sorting conditions for all lists, and they are:</p>
          <p class="text-about brown ">&#9679;&emsp;“Sorting: by default” — by the sequence number in the database table (also known as ID#).</p>
          <p class="text-about brown ">&#9679;&emsp;“Created: Newest first” — sorted by the date the record was created in the database. The list will show the most recently created records first.</p>
          <p class="text-about brown ">&#9679;&emsp;“Created: Oldest first” — sorted by the date the record was created in the database. The list will show the first created records first.</p>
          <p class="text-about brown ">&#9679;&emsp;“Updated: Newest first” — by the date of the record update in the database. The list will show the most recently updated records first.</p>
          <p class="text-about brown ">&#9679;&emsp;“Updated: Oldest first” — by the date of the record update in the database. The list will show the most recently updated records first.</p>
          <p class="text-about brown ">&#9679;&emsp;Additionally, each list has optional sorting conditions. They are described in the relevant sections of the Instructions.</p>
        </div>
      </details>
      {{-- Start - Content statistics  ---}}
      <details name="faq">
        <summary>Start&nbsp;&#8594;&nbsp;Content statistics</summary>
        <div class="content-about">
          <p class="text-about">The “Start” page is the starting point for the “Admin Panel”. On it, you can view content statistics charts.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_01_Start.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Here is a description of the elements on the “Start” page:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;The “Categories” chart shows which categories of your hobbies are available on the website and in what status.</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;The “Items” chart shows the distribution of objects in the catalog by status (active or draft) in percentage terms. You can also see the number of objects by status by hovering the mouse over the corresponding area of the chart.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;The “Users” chart shows the distribution of website users by role (administrator or guest). You can also view the number of users by status.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;The “Mails” chart shows the distribution of messages from users registered on the site by status (active or closed). You can also check the number of messages by status.</p>
          <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;The chart “Items by colors” shows which colors you use in your work and the number of objects by color.</p>
        </div>
      </details>
      {{-- Categories  ---}}
      <details name="faq" >
        <summary>Categories</summary>
        <div class="content-about">
          <p class="text-about">On the “Categories” page, you can see a list of categories of objects in the catalog — these are your hobbies. You can create new categories, as well as make changes to existing ones.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_02_Categories.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Here is a description of the elements of the “Categories” page:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Search by word or phrase in the title, in the description, by status, by date of last modification. Enter part or all of what you need to find, click &#128269;&#65038; (“magnifying glass”), and you’ll see the results in the table. To clear the search field, press &#10006;.</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Add category". Click &#10010 ("plus"); and the form for adding a category will appear.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Edit category". Click &#128393; ("pencil") and the form for editing the category will open.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Delete category". Click &#128465;&#65038; ("trash can"), the category will be deleted. The deletion will need to be confirmed in the window with the question.</p>
          <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;Sorting the category list. Optional sorting conditions:</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Titles: from A to Z” — category titles in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Titles: from Z to A” — category titles in reverse alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Statuses: from A to Z” — statuses of categories in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Statuses: from Z to A” — category statuses in reverse alphabetical order.</p>
        </div>
        {{-- Categories. Category create  ---}}
        <details name="faq-sub">
          <summary>Category create</summary>
          <div class="content-about">
            <p class="text-about">To add a category, fill out and save this form.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_02-1_Categories_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Title". Enter the name of the new category. This field is required.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Description". Enter the description of the new category. This field is not mandatory, so you can leave it empty.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Status". Set the status of the new category. I advise you to leave the default "Draft" until you fill in the new category with objects. Then you will change it to "Active" and the new category, along with your objects, will be displayed on the site in the catalog.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the new category and close the addition form. You will return to the list of categories in the Admin Panel and will see the newly added hobby category in the list.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Clear". If you want to clear the form fields, click this button.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about adding a new category, click this button. You will return to the list of categories in the Admin Panel, and the new category will not be listed.</p>
          </div>
        </details>
        {{-- Categories. Category edit  ---}}
        <details name="faq-sub">
          <summary>Category edit</summary>
          <div class="content-about">
            <p class="text-about">To change the category from the list, make the necessary changes and save this form.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_02-2_Categories_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Title". Here you can change the category name.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Description". Here you can change the category description.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"ID#". This is the unique number of the selected category; it is provided for informational purposes only, and you will not be able to change this number.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Status". Here you can change the status of a category, for example, set "Active" so that this category and its objects are displayed on the site in the catalog.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the changes you’ve made and close the editing form.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button.</p>
          </div>
        </details>
      </details>
      {{-- Colors  ---}}
      <details name="faq" >
        <summary>Colors</summary>
        <div class="content-about">
          <p class="text-about">The “Colors” page shows a list of the colors you use in your work. You can add new items and also make changes to the existing ones.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_03_Colors.png')}}"
              alt="admin-colors"
            />
          <p class="text-about">Here is a description of the elements of the “Colors” page:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Search by word or phrase in the color name, in the description, or by the date of the last modification. Enter part or all of what you need to find, click &#128269;&#65038; (“magnifying glass”), and you’ll see the results in the table. To clear the search field, press &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Add color". Click &#10010; ("plus") and the form for adding a color will appear.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Edit color". Click &#128393; ("pencil") and the form for editing the color will open.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Delete color". Click &#128465;&#65038; ("trash can") and the color will be removed. The deletion will need to be confirmed in the window with the question.</p>
          <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;Sorting the list of colors. Optional sorting conditions:</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Titles: from A to Z” — color titles in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Titles: from Z to A” — color titles in reverse alphabetical order.</p>
        </div>
        {{-- Colors. Color create  ---}}
        <details name="faq-sub">
          <summary>Color create</summary>
          <div class="content-about">
            <p class="text-about">To add a new color, fill out and save this form:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_03-1_Colors_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Title". Enter the name of the new color. This field is required.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Description". Enter a description of the new color. If you want the description to show a square colored in that shade, specify the color in HEX format in the description field. This field is not mandatory, so you can leave it empty.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the new color and close the add form. You will return to the list of colors in the Admin panel and will see the newly added color in the list.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Clear". If you want to clear the form fields, click this button.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button. You’ll go back to the list of colors in the Admin Panel, and the new color won’t be there.</p>
          </div>
        </details>
        {{-- Colors. Color edit  ---}}
        <details name="faq-sub">
          <summary>Color edit</summary>
          <div class="content-about">
            <p class="text-about">To change the color from the list, make the necessary changes and save this form:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_03-2_Colors_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Title". Here you can change the color name.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Description". Here you can change the color description.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"ID#". This is the unique color number in the list. It is shown for informational purposes only, and you won’t be able to change this number.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the changes you’ve made and close the editing form.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button.</p>
          </div>
        </details>
      </details>
      {{-- Catalog  ---}}
      <details name="faq" >
        <summary>Catalog</summary>
        <div class="content-about">
          <p class="text-about">On the “Catalog” page, you can see a list of catalog items — these are your works. You can add new works to the catalog, as well as make changes to the items that already exist in the catalog.</p>
          <p class="text-about">If you want to add a new category items to the catalog, first create that category (see the “Categories” section), and then add items to it.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_04_Catalog.png')}}"
              alt="admin-start"
            />
          <p class="text-about">Here is a description of the elements on the “Catalog” page:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Search by word or phrase in the object name, in the description, by status, by the date of the last modification, as well as by price value, year, size (enter the search in the format you use to describe sizes), by the “Palettes” type (“monochrome”, “multicolor”). Enter part or all of what you need to find, click &#128269;&#65038; (“magnifying glass”), and you’ll see the results in the table. To clear the search field, press &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Add item". Click &#10010 ("plus") and the form for adding an object will open.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Edit item". Click &#128393 ("pencil") and the form for editing the object will open.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Delete item". Click &#128465;&#65038; ("trash can") and the object will be deleted. The deletion will need to be confirmed in the question window.</p>
          <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;Sorting a list of items. Optional sorting conditions:</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Titles: from A to Z” — titles of items in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Titles: from Z to A” — titles of items in reverse alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Status: from A to Z” — item statuses in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Status: from Z to A” — item statuses in reverse alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Category: from A to Z” – Items categories in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Category: from Z to A” – Items categories in reverse alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Palette: from A to Z” — types of item palettes in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Palette: from Z to A” — types of item palettes in reverse alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Cost: cheaper first” — the cost of items in ascending order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Cost: higher first” — the cost of items in descending order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Year: Newest firs” — the years when the items were created, in ascending order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Year: Oldest first” — the years when the items were created, in descending order.</p>
        </div>
        {{-- Catalog. Item create  ---}}
        <details name="faq-sub">
          <summary>Item create</summary>
          <div class="content-about">
            <p class="text-about">To add a new item to any hobby category in the catalog, fill out and save this form:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_04-1_Catalog_Create.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;“Attached images.” This panel displays the images you have already attached to the object. Using the “Unlink” checkbox, which is available for each image, you can remove the image from the object. The unlinked file will remain in the image storage on the app server and will be available for new selection. You can also reassign the main image for the object, which will be displayed in the object’s card in the Catalog on the website</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;“Selected files.” Here you can select and attach a new image file. If you click the “Select files” button, a file selection dialog will open from your computer. Select a file or several files with an image of the object. You can attach files in the following formats: png, jpg, jpeg, gif, webp.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;“Select from server storage (number)". Here you can select image files that are saved on the application server. The (number) in parentheses indicates the number of image files on the server that are available for your selection.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Title". Enter the name of the new item. This field is required.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Description". Enter a description of the new item. This field is not mandatory, so you can leave it empty.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Category". Select the item category from the drop‑down list. This field is required.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Colors". Choose at least one color that you used when creating your work. You can choose several colors characteristic of the item.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Size". Specify the dimensions of the item if you consider it necessary. This field is not mandatory, so you can leave it empty.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Year". Specify the year the item was created. This field is required.</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"Cost". Here you can indicate the cost of the item for sale. This is not mandatory, and besides, you can hide this field, and it won’t be displayed for items in the catalog on the site.</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"Currency". If you have specified the cost of the item, then indicate here in which currency. Four currencies are available: Armenian dram, US dollar, Euro, and Russian ruble.</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"Status". Set the status of the new item. If the category of the new item is active (its status is “Active”) and you want the new item to be immediately displayed in the catalog on the site, set the status to “Active”.</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"Palette". Choose the palette type for the new item – “monochrome” or “multicolor”.</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"Is New". If you want the item to be displayed on the website’s main page in the “New Arts” section, check this box.</p>
            <p class="text-about"><strong class="el-marker">15</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the new item and close the addition form. You will return to the list of items in the “Catalog” section of the Admin Panel, and you will see the newly added item in the list.</p>
            <p class="text-about"><strong class="el-marker">16</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button. You will return to the list of items in the “Catalog” section of the Admin Panel, and the new item will not be listed.</p>
          </div>
        </details>
        {{-- Catalog. Item edit  ---}}
        <details name="faq-sub">
          <summary>Item edit</summary>
          <div class="content-about">
            <p class="text-about">To modify the catalog object data, make the changes and save this form.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_04-2_Catalog_Edit.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"“Attached images.” This panel displays the images you have already attached to the object. Using the “Unlink” checkbox, which is available for each image, you can remove the image from the object. The unlinked file will remain in the image storage on the app server and will be available for new selection. You can also reassign the main image for the object, which will be displayed in the object’s card in the Catalog on the website.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;“Selected files.” Here you can select and attach a new image file. If you click the “Select files” button, a file selection dialog will open from your computer. Select a file or several files with an image of the object. You can attach files in the following formats: png, jpg, jpeg, gif, webp.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;“Select from server storage (number)”. Here you can select image files that are saved on the application server. The (number) in parentheses indicates the number of image files on the server that are available for your selection.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Title". Here you can change the item’s name.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Description". Here you can change the item’s description.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Category". Here you can change the item category from the drop‑down list. This field is required.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Colors". Here you can change the color or colors of the item.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Size". Here you can change the dimensions of the item.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Year". Here you can change the year the item was created.</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"Cost". Here you can change the item’s cost.</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"Currency". Here you can change the currency of the item’s cost. There are four available currencies: Armenian dram, US dollar, Euro, and Russian ruble.</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"Status". Here you can change the item’s status. If the category of the item is active (it has the status “Active”) and you want the item to be displayed in the catalog on the website, set the status to “Active”.</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"Palette". Here you can change the type of the item’s palette – “monochrome” or “multicolor”.</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"Is New". Here you can change the condition for displaying the item on the website’s main page in the “New Arts section.</p>
            <p class="text-about"><strong class="el-marker">15</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the changes and close the data modification form. You will return to the list of items in the “Catalog” section in the Admin panel.</p>
            <p class="text-about"><strong class="el-marker">16</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button. You will return to the list of items in the “Catalog” section of the Admin Panel.</p>
          </div>
        </details>
        {{-- Catalog. Select files  ---}}
        <details name="faq-sub">
          <summary>Select files</summary>
          <div class="content-about">
            <p class="text-about">For each item in the catalog, you can select several image files.</p>
            <p class="text-about">You can select files both from your computer’s local disk and from the application’s storage on the server.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_04-3_Catalog_Create_Files_comp.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;“Select from the computer local disk.” After clicking the “Select Files” button when creating a catalog item, a file selection dialog box opens. Several files are selected in the standard way for your OS (for Windows, with the Ctrl key held down).</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_04-4_Catalog_Create_Files_serv.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;“Selected images from the local disk.” Select files in dialog “1,” and the images will appear in this panel.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;“Select from server storage”. If you want to attach an image to an item that you’ve already used in the app before, click this button. A panel with images available in the app’s storage will open. If you click this button again, the panel with pictures will close.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;“Panel with images in the application’s storage.” Here you can select images that you have already used in the application and attach them to an item. The panel opens when you click the “Select from server storage” button, and closes when you press the same button again.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;“Search by file name.” This is a search by file name in the repository. The search is contextual; enter the file name, and the list will be filtered immediately.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;Adding and assigning the Main Image. On the file cards with images, there is a “Add” checkbox and a “Main” button. You need to check the “Add” checkbox if you want to add an image to the item. Select the “Main” button for the image that will be displayed in the item card in the Catalog on the website. There can be only one main image for an item.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_04-6_Catalog_Edit_Files_comp.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;List of linked images for the item. If you are editing an item and images are already linked to it, they will be displayed in this panel. If you check the “Unlink” checkbox, the image will be unlinked from the item and will not be displayed in it after saving the changes.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;Selecting a file from the local disk. Use this to add an image from the local disk, as when creating an item.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_04-7_Catalog_Edit_Files_serv.png')}}"
              alt="admin-colors"
            />
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;Adding images from the application’s storage. Use the same method as when creating an item.</p>
            <p class="text-about">After selecting and saving several images in the item, all of them will be displayed in the detailed item card in the Catalog on the website. This card opens when you click on the item in the Catalog on the website.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_04-8_Catalog_Front_show.png')}}"
              alt="admin-colors"
            />

          </div>
        </details>
      </details>
      {{-- Page elements  ---}}
      <details name="faq" >
        <summary>Page elements</summary>
        <div class="content-about">
          <p class="text-about">The “Page Elements” section displays a list of website page elements for which you can customize the content — change the text, color, or replace the image.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_05_Page_Elements.png')}}"
              alt="admin-elements"
            />
          <p class="text-about">Here is the description of the “Page Elements” section:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Search by word or phrase in the page title where the element is located, in the element’s content, by visibility status, or by the date of the last modification. Enter part or all of what you need to find, click &#128269;&#65038; (“magnifying glass”), and you’ll see the results in the table. To clear the search field, click &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Edit element". Click &#128393; ("pencil") and the form for editing the element will open.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;List of editable page elements</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Sorting the list of page elements. Optional sorting conditions:</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Page: from A to Z” — page names listing elements in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Page: from Z to A” — page names indicating the arrangement of elements in reverse alphabetical order.</p>
        </div>
        {{-- Page elements. Element edit  ---}}
        <details name="faq-sub">
          <summary>Element edit</summary>
          <div class="content-about">
            <p class="text-about">To change the data of the selected page element, make the necessary changes and save this form:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_05-1_Page_Elements_Edit.png')}}"
              alt="admin-element-edit"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Title". Here you can change the text for the English locale of the website.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Title RU". Here you can change the text for the Russian locale of the website.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Color". Here you can change the text color of the element. Enter the new color in HEX format.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"ID#". This is the unique number of the element in the list. It is provided for informational purposes. You cannot change it.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Page". This is the name of the website page where the element is located. It is provided for informational purposes. You cannot change the page.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Is Visible". This is the visibility status of the element on the page. If you uncheck the box, the element will not be displayed on the page.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the changes and close the element editing form. You will return to the list of elements in the “Page Elements” section in the Admin Panel.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button. You will return to the list of elements in the “Page Elements” section in the Admin Panel.</p>
            <p class="text-about">For image elements, instead of fields 1 and 2, there will be a “Select file” button. Select a new image and save the changes. Your new image will be displayed on the website.</p>
          </div>
        </details>
        {{-- Page elements. List  ---}}
        <details name="faq-sub">
          <summary>List of editable page elements</summary>
          <div class="content-about">
            <p class="text-about">Here is a list of elements whose content and visibility you can change:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_05-2_Pages_elements_List.png')}}"
              alt="admin-elements-list"
            />
            
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"title_link_catalog" - The link on the Home page to go to the Catalog.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"welcome_text" - Welcome text on the Home page</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"collage_img" - The image in the center of the Home page.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"title_new" - Link to the section of New arts on the Home page.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"title_catalog" - The title of the Catalog page.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"left_top_img" - The top‑left image on the About page.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"right_bottom_img" - The bottom‑right image on the “About” page.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"title_top" - The title of the top‑right section on the About page.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"title_bottom" - The title of the bottom-left section on the About page.</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"text_top" - The text in the top‑right section on the About page.</p>
            <p class="text-about"><strong class="el-marker">11</strong>&nbsp;&#8594;&nbsp;"text_bottom" - The text in the bottom‑left section on the About page.</p>
            <p class="text-about"><strong class="el-marker">12</strong>&nbsp;&#8594;&nbsp;"title_site" - The website title is located at the top of all pages.</p>
            <p class="text-about"><strong class="el-marker">13</strong>&nbsp;&#8594;&nbsp;"copyrights_owner" - The name or nickname of the website owner (author) at the bottom of all pages.</p>
            <p class="text-about"><strong class="el-marker">14</strong>&nbsp;&#8594;&nbsp;"copyrights_years" - The year or years during which the website was relevant.</p>
            <p class="text-about"><strong class="el-marker">15</strong>&nbsp;&#8594;&nbsp;"signature_img" - The image with the website owner’s (author’s) signature at the bottom of all pages.</p>
            <p class="text-about"><strong class="el-marker">16</strong>&nbsp;&#8594;&nbsp;"cost_field" - Fields for displaying the cost and currency in the catalog item cards.</p>
          </div>
        </details>
      </details>
      {{-- Images cleaner  ---}}
      <details name="faq" >
        <summary>Images cleaner</summary>
        <div class="content-about">
          <p class="text-about">On this page, you can view a list of images that are stored in the repository but are not linked to any catalog items or website pages. Such images remain after replacing images in catalog objects or in page elements of the website. If there are too many of them, they can “slow down” your work with the website. Therefore, sometimes you need to carry out this cleanup. To do this, you first need to select the images to be deleted from the list by checking the box, and then click the “Delete selected files” button and confirm the deletion.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_06_Images_cleaner.png')}}"
              alt="admin-images-cleaner"
            />
          <p class="text-about">Here is the description of the elements on the “Image Cleaner” page:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"Delete selected files". Click to delete the selected image files.</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Select file to delete". Check the box if you want to delete the image file. You can select all files in the list at once by checking the box in the table header.</p>
        </div>
      </details>
      {{-- Users  ---}}
      <details name="faq" >
        <summary>Users</summary>
        <div class="content-about">
          <p class="text-about">The “Users” page displays a list of users registered on the website. As a rule, users register themselves, but you have the option to register a user yourself, as well as make changes to the data of users who have already been registered.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_07_Users.png')}}"
              alt="admin-users"
            />
          <p class="text-about">Here is the description of the elements on the “Users” page:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;The search is based on the user's name/nickname, e-mail address, role – "admin" or "guest", and the date of the last login to the site. Enter part or all of what you need to find, click &#128269;&#65038; (“magnifying glass”), and you’ll see the results in the table. To clear the search field, click &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Add user". Click &#10010; ("plus") and the form for adding a user will open.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Edit user". Click &#128393; ("pencil") and the form for editing the user’s data will open.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Delete user". Click &#128465;&#65038; ("trash can") and the user will be removed from the list of registered users on the website. The deletion will need to be confirmed in the window with the question.</p>
          <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;Sorting the user list. Optional sorting conditions:</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Name: from A to Z” — user names in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Name: from Z to A” — user names in reverse alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Role: from A to Z” — user roles in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Role: from Z to A” — user roles in reverse alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Last login: Newest first” — sorted by the date of the last login. The list will show the newest dates first.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Last login: Oldest first” — sorted by the date of the last login. The list will display the older dates first.</p>
        </div>
        {{-- Users. User create ---}}
        <details name="faq-sub">
          <summary>User create</summary>
          <div class="content-about">
            <p class="text-about">To add a new user, fill out and save this form:</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_07-1_Users_Create.png')}}"
              alt="admin-users-create"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"IsAdmin". Select the user role on the website — “admin” or “guest”. This field is required. By default, all users are “guests”.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Name". Enter the name/nickname of the new user. This field is required.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"E-mail". Enter the e-mail address of the new user. This field is required. The address is verified during registration.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Password". Enter the user’s password. This field is required. When saving the user, the password will be encrypted. Remember the password you entered so that you can pass it on to the user to log in to the website.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;“Generate a random password.” Check this box if you want to generate a password randomly. When saving the user’s data, the password will be encrypted. Remember the entered or generated password so you can pass it to the user to log in to the site.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;“Copy password.” Click if you want to copy the entered or generated password to remember it.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the new user and close the addition form. You will return to the list of users in the Admin panel, and you will see the newly added user in the list.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Clear". If you want to clear the form fields, click this button.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button. You will return to the list of users in the Admin panel, and the new user will not be included in the list.</p>
          </div>
        </details>
        {{-- Users. User edit  ---}}
        <details name="faq-sub">
          <summary>User edit</summary>
          <div class="content-about">
            <p class="text-about">To change the user data, make the necessary changes and save this form.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_07-2_Users_Edit.png')}}"
              alt="admin-users-edit"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"IsAdmin". Here you can change the user’s role.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"ID#". This is the user’s unique number in the list; it is shown for informational purposes only, and you won’t be able to change this number.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Name". Here you can change the user’s name/nickname.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"E-mail". Here you can change the user’s e‑mail address.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Password". Here you can change the user’s password. You can enter the new password manually or generate a random password by checking box 6. If no action is taken, the password will not be changed.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Generate random password". Check this box if you want to change the password and have it generated randomly. When changes are saved in the user’s data, the password will be encrypted. The entered or generated password should be remembered so that it can be shared with the user for logging in to the website.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;“Copy password.” Click if you want to copy the entered or generated password to remember it.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the changes you’ve made and close the editing form.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;"Clear". If you want to clear the form fields and fill them in again, click this button.</p>
            <p class="text-about"><strong class="el-marker">10</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button.</p>
          </div>
        </details>
      </details>
      {{-- Mails  ---}}
      <details name="faq" >
        <summary>Mails</summary>
        <div class="content-about">
          <p class="text-about">The “Mails” page displays a list of messages from users registered on the site. You can view the messages and change their status to “Close”.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_08_Mails.png')}}"
              alt="admin-mails"
            />
          <p class="text-about">Here is a description of the elements of the “Mails” page.:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Search by word or phrase in the message text, in the username, by status, or by the date of the last modification. Enter part or all of what you need to find, click &#128269;&#65038; (“magnifying glass”), and you’ll see the results in the table. To clear the search field, click &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Edit mail". Click &#128393: ("pencil") and the form for editing the message will open.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Delete mail". Click &#128465;&#65038; ("trash can") and the message will be deleted. The deletion will need to be confirmed in the window with the question.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Sorting the list of messages from users. Optional sorting conditions:</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“User name: from A to Z” — user names in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“User name: from Z to A” — user names in reverse alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Status: from A to Z” — message statuses in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Status: from Z to A” — message statuses in reverse alphabetical order.</p>
        </div>
        {{-- Mails. Mail edit  ---}}
        <details name="faq-sub">
          <summary>Mail viewing and editing</summary>
          <div class="content-about">
            <p class="text-about">To modify the message, make the changes and save this form. Use the same form to view the message. You can change the status to “Close”, which will mean that the message has been read. You can also edit the message text, for example, write a comment.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_08-1_Mails_Edit.png')}}"
              alt="admin-mails-edit"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"User name". This is the username of the person who sent the message. It is shown for information.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"User ID". This is the user’s unique number in the list. It is shown for information.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"User e-mail". This is the email address of the user who sent the message. It is shown for information.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Description". This is the message text. You can make edits (moderation) and leave a comment, for example, “reply.” Later, you can find such messages in the general list using the comments.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Mail ID". This is the unique message number in the list; it is shown for information.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Status". Here you can change the status of the message. Set the status to "Close" if you have read the message and are not going to work with it anymore.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Save & close". Save the changes and close the message editing form. You will return to the list of messages in the “Mails” section in the Admin Panel.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button. You will return to the list of messages in the “Mails” section in the Admin panel.</p>
          </div>
        </details>
      </details>
      {{-- Notifications  ---}}
      <details name="faq" >
        <summary>Notifications</summary>
        <div class="content-about">
          <p class="text-about">On the “Notifications” page, you can see a list of notifications sent to the email addresses of users registered on the website. You can create and send new notifications, as well as clear the list of completed notifications.</p>
          <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_09_Notifications.png')}}"
              alt="admin-notifications"
            />
          <p class="text-about">Here is a description of the elements of the “Notifications” page:</p>
          <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;Search by word or phrase in the message subject, in the message text, in the username, or by the notification date. Enter part or all of what you need to find, click &#128269;&#65038; (“magnifying glass”), and you’ll see the results in the table. To clear the search field, click &#10006;</p>
          <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Add notification". Click &#128393: ("pencil") and the form for adding a notification will open.</p>
          <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Notifications cleaner". Click this button, and a form for clearing the notifications list will open.</p>
          <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;Sorting the list of user notifications. Optional sorting conditions:</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Subject: from A to Z” — notification subjects list in alphabetical order.</p>
          <p class="text-about brown">&emsp;&emsp;&#9679;&emsp;“Subject: from Z to A” – notification subjects list in reverse alphabetical order.</p>
          <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;Viewing the notifications list content.</p>
        </div>
        {{-- Notifications. Notification create ---}}
        <details name="faq-sub">
          <summary>Notification create and send</summary>
          <div class="content-about">
            <p class="text-about">To add and send a new notification, fill out and submit this form..</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_09-1_Notifications_Create.png')}}"
              alt="admin-notifications-create"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;«Users E-mails». Select users, at least one, to whom you want to send the notification. This field is required.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Select all users". If you check this box, all users registered on the website will be selected for the notification.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Subject". Enter the subject of the notification. This field is required.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Message". Enter the notification text. This field is required.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Send & close". Send a new notification and close the addition form. You will return to the notifications list in the Admin panel and will see the newly added and sent notification in the list.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Clear". If you want to clear the form fields, click this button.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button. You’ll return to the list of notifications in the Admin Panel, and there won’t be a new notification in the list.</p>
          </div>
        </details>
        {{-- Notifications. Notifications cleaner  ---}}
        <details name="faq-sub">
          <summary>Notifications cleaner</summary>
          <div class="content-about">
            <p class="text-about">This form is used to remove notifications list from the general list. You can select the notifications you want to delete using filters, view the list of notifications selected for deletion, and delete the selected notifications.</p>
            <p class="text-about">To create a list of notifications for deletion, it is enough to set at least one filter.</p>
            <img
              class="guide-img"
              src="{{ Vite::asset('resources/images/guides/en/en_09-2_Notifications_Cleaner.png')}}"
              alt="admin-notifications-cleaner"
            />
            <p class="text-about"><strong class="el-marker">1</strong>&nbsp;&#8594;&nbsp;"User ID". This is a filter for selecting the user whose notifications list you want to delete.</p>
            <p class="text-about"><strong class="el-marker">2</strong>&nbsp;&#8594;&nbsp;"Subject". This is a filter for selecting the subject of notifications list you want to delete.</p>
            <p class="text-about"><strong class="el-marker">3</strong>&nbsp;&#8594;&nbsp;"Only for Date". This is a filter based on the sending date for deletion.</p>
            <p class="text-about"><strong class="el-marker">4</strong>&nbsp;&#8594;&nbsp;"Date and older". This is a filter based on the sending date. Notifications on or before this date will be deleted.</p>
            <p class="text-about"><strong class="el-marker">5</strong>&nbsp;&#8594;&nbsp;"Preview...". Click this button to view the list of notifications to be deleted, selected according to the filters you have set.</p>
            <p class="text-about"><strong class="el-marker">6</strong>&nbsp;&#8594;&nbsp;"Reset". This button is used to reset the installed filters.</p>
            <p class="text-about"><strong class="el-marker">7</strong>&nbsp;&#8594;&nbsp;"Cancel". If you’ve changed your mind about making the changes, click this button. You will return to the notifications list in the Admin Panel.</p>
            <p class="text-about"><strong class="el-marker">8</strong>&nbsp;&#8594;&nbsp;"Delete selection". This button is for deleting selected notifications. After deletion, you will return to the list of notifications in the Admin panel. The deleted notifications will not be in the list.</p>
            <p class="text-about"><strong class="el-marker">9</strong>&nbsp;&#8594;&nbsp;Notifications list, selected using filters for deletion. This is a list of notifications that you selected for deletion using filters 1–4.</p>
          </div>
        </details>
      </details>
    </div>
  </div>

</div>  
