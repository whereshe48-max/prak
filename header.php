<!-- Логотип и название -->
<a href="?page=home" class="header-link" style="position: absolute; z-index: 30;">
    <img style="width: 112px; 
    height: 112px; 
    left: 73px; 
    top: 5px; 
    position: absolute" src="assets/images/image-1.png" alt="Логотип">
</a>
<a href="?page=home" class="header-link" style="display: block; width: 411px; height: 86px; left: 241px; top: 15px; position: absolute; color: #397292; font-size: 32px; font-family: Jost; font-weight: 900; text-decoration: none; z-index: 30;">
    Каменск-Уральский<br/>металлургический завод
</a>

<?php if (is_logged_in()): ?>
<!-- Залогинен: Личный кабинет + Выйти -->
<div class="menu-item" style="width: 225px; height: 48px; left: 1013px; top: 35px; position: absolute; color: black; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30; display: flex; align-items: center; justify-content: center; border-radius: 50px; border: 1px #007AFF solid;">
    <a href="?page=cabinet">Личный кабинет</a>
</div>
<div class="menu-item" style="width: 130px; height: 48px; left: 1255px; top: 35px; position: absolute; color: black; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30; display: flex; align-items: center; justify-content: center; border-radius: 50px; border: 1px #007AFF solid;">
    <a href="?page=logout">Выйти</a>
</div>
<?php else: ?>
<!-- Не залогинен: Вход + Регистрация -->
<div class="menu-item" style="width: 50px; height: 23px; left: 1057px; top: 47px; position: absolute; color: black; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=login">Вход</a>
</div>
<div class="menu-item" style="width: 136px; height: 23px; left: 1190px; top: 47px; position: absolute; color: black; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=register">Регистрация</a>
</div>
<div style="width: 137px; height: 48px; left: 1013px; top: 35px; position: absolute; background: rgba(0,122,255,0); border-radius: 50px; border: 1px #007AFF solid; z-index: 25;"></div>
<div style="width: 204px; height: 48px; left: 1155px; top: 35px; position: absolute; background: rgba(0,122,255,0); border-radius: 50px; border: 1px #007AFF solid; z-index: 25;"></div>
<?php endif; ?>

<!-- Основное меню -->
<div class="menu-item" style="width: 123px; height: 23px; left: 19px; top: 132px; position: absolute; color: white; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=about" data-page="about">О компании</a>
</div>
<div class="menu-item" style="width: 123px; height: 23px; left: 191px; top: 132px; position: absolute; color: white; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=products" data-page="products">Продукция</a>
</div>
<div class="menu-item" style="width: 245px; height: 23px; left: 363px; top: 132px; position: absolute; color: white; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=disclosure" data-page="disclosure">Раскрытие информации</a>
</div>
<div class="menu-item" style="width: 145px; height: 23px; left: 657px; top: 132px; position: absolute; color: white; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=suppliers" data-page="suppliers">Поставщикам</a>
</div>
<div class="menu-item" style="width: 139px; height: 23px; left: 851px; top: 132px; position: absolute; color: white; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=buyers" data-page="buyers">Покупателям</a>
</div>
<div class="menu-item" style="width: 99px; height: 23px; left: 1039px; top: 132px; position: absolute; color: white; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=vacancies" data-page="vacancies">Вакансии</a>
</div>
<div class="menu-item" style="width: 90px; height: 23px; left: 1187px; top: 132px; position: absolute; color: white; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=news" data-page="news">Новости</a>
</div>
<div class="menu-item" style="width: 102px; height: 23px; left: 1326px; top: 132px; position: absolute; color: white; font-size: 20px; font-family: Inter; font-weight: 600; z-index: 30;">
    <a href="?page=contacts" data-page="contacts">Контакты</a>
</div>