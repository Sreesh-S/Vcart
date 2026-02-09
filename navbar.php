<!--NAVBAR-->
<nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
    <div class="container-fluid" id="head">
        <a class="navbar-brand" href="#"><img src="images/logonew.png" alt="" height="25" width="90px"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" href="#head"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="home.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="products.php">Products</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="true">
                        Categories
                    </a>
                <li><a class="dropdown-item" href="products.php#daily">Daily-fresh</a></li>
                <li><a class="dropdown-item" href="products.php#vegiee">Vegetables</a></li>
                <li><a class="dropdown-item" href="products.php#fruits">Fruits</a></li>
                <li><a class="dropdown-item" href="products.php#spice">Spices and Dried items</a></li>
            </ul>
            </li>
            </ul>
            <form class="d-flex" role="search">
                <input class="form-control me-1" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-success me-2" type="submit">Search</button>
                <button class="btn btn-outline-warning me-4" type="button" onclick="window.location.href='procart.php'">
                    <?php
                    if (isset($numcart) && $numcart > 0) {
                        echo "<span class='badge bg-warning'>$numcart</span>&nbsp;";
                    }
                    ?> Cart
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- Popper.js Core -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>