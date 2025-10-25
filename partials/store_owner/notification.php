         <?php require_once __DIR__ . "/../../controllers/store_owner/SettingsController.php"; ?>

         <?php
            // Fetch notifications
            ?>

         <div class="noti-wrap">

             <div class="noti__item js-item-menu">
                 <i class="zmdi zmdi-notifications"></i>
                 <span class="quantity">0</span>
                 <div class="notifi-dropdown js-dropdown">
                     <div class="notifi__title">
                         <p>You have 0 Notifications</p>
                     </div>

                     <!-- Notification Item -->
                     <div class="notifi__item">
                         <div class="bg-c3 img-cir img-40">
                             <i class="zmdi zmdi-alert-triangle"></i>
                         </div>
                         <div class="content">
                             <p>Some Message</p>
                             <span class="date">
                                 The date
                             </span>
                         </div>
                     </div>

                     <!-- No notifications -->
                     <div class="notifi__item">
                         <div class="bg-c1 img-cir img-40">
                             <i class="zmdi zmdi-email-open"></i>
                         </div>
                         <div class="content">
                             <p>No new notifications</p>
                         </div>
                     </div>

                 </div>
             </div>
         </div>