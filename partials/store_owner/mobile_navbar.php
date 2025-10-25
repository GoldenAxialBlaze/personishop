          <?php require_once __DIR__ . "/../../config/base.php"; ?>

          <nav class="navbar-mobile">
              <div class="container-fluid">
                  <ul class="navbar-mobile__list list-unstyled">
                      <li>
                          <a href="<?= BASE_URL . '/views/store_owner/dashboard/index.php' ?>">
                              <i class="fas fa-tachometer-alt"></i> Dashboard
                          </a>
                      </li>

                      <li>
                          <a href="<?= BASE_URL . '/views/store_owner/product_category/product_category_list.php' ?>">
                              <i class="fa-solid fa-boxes-stacked"></i> Product Category
                          </a>
                      </li>

                      <li>
                          <a href="<?= BASE_URL . '/views/store_owner/product/product_list.php' ?>">
                              <i class="fa-solid fa-box"></i> Product Management
                          </a>
                      </li>

                      <li>
                          <a href="<?= BASE_URL . '/views/store_owner/sales/sales_list.php' ?>">
                              <i class="fa-solid fa-hand-holding-dollar"></i> Sales Management
                          </a>
                      </li>

                      <li>
                          <a href="<?= BASE_URL . '/views/store_owner/settings/change_password.php' ?>">
                              <i class="fa-solid fa-gears"></i> Change Password
                          </a>
                      </li>

                  </ul>
              </div>
          </nav>