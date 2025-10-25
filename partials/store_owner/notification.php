         <?php require_once __DIR__ . "/../../controllers/store_owner/SettingsController.php"; ?>

         <?php
            $controller = new SettingsController();
            $notifications = $controller->fetchNotifications();
            $notificationCount = !empty($notifications) ? count($notifications) : 0;
            ?>

         <div class="noti-wrap">

             <div class="noti__item js-item-menu">
                 <i class="zmdi zmdi-notifications"></i>
                 <span class="quantity"><?= $notificationCount ?></span>
                 <div class="notifi-dropdown js-dropdown">
                     <div class="notifi__title">
                         <p>You have <?= $notificationCount ?> Notifications</p>
                     </div>

                     <!-- Notification Item -->
                     <?php if (!empty($notifications)) : ?>
                         <?php foreach ($notifications as $notification) : ?>
                             <div class="notifi__item">
                                 <div class="bg-c3 img-cir img-40">
                                     <i class="zmdi zmdi-alert-triangle"></i>
                                 </div>
                                 <div class="content">
                                     <p><?= !empty($notification['message']) ? $notification['message'] : '----' ?></p>
                                     <span class="date">
                                         <?= !empty($notification['created_at']) ? date_format(new DateTime($notification['created_at']), 'M d, Y h:i A') : '----' ?>
                                     </span>
                                 </div>
                             </div>
                         <?php endforeach; ?>
                     <?php else: ?>
                         <div class="notifi__item">
                             <div class="bg-c1 img-cir img-40">
                                 <i class="zmdi zmdi-email-open"></i>
                             </div>
                             <div class="content">
                                 <p>No new notifications</p>
                                 <span class="date">--</span>
                             </div>
                         </div>
                     <?php endif; ?>
                 </div>
             </div>
         </div>