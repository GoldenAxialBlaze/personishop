              <?php require_once __DIR__ . "/../../config/base.php"; ?>

              <aside class="menu-sidebar d-none d-lg-block">
                  <div class="logo">
                      <a href="<?= BASE_URL . '/views/store_owner/dashboard/index.php' ?>">
                          <h1>PersoniShop</h1>
                      </a>
                  </div>

                  <div class="menu-sidebar__content js-scrollbar1">
                      <nav class="navbar-sidebar">
                          <ul class="list-unstyled navbar__list">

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
                      </nav>
                  </div>
              </aside>