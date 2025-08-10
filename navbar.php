<nav id="nav-menu-container">
				        <ul class="nav-menu">
				          <li class="menu-active"><a href="index.php">Home</a></li>
						  <li class="menu-has-children"><a href="">Types</a>
				            <ul>
								<li><a href="./view-categories.php?type=Internship">Internship</a></li>
								<li><a href="./view-categories.php?type=PartTimeJob">Part Time Job</a></li>
				            </ul>
				          </li>
				          <li><a href="./view-applications.php">Appliactions</a></li>
				          <li><a href="./view-payments.php">Payments</a></li>
				          <!-- <li><a href="about-us.php">About Us</a></li> -->
				          <!-- <li><a href="category.html">Category</a></li> -->
				          <!-- <li><a href="price.html">Price</a></li> -->
				          <!-- <li><a href="blog-home.html">Blog</a></li> -->
				          <!-- <li><a href="contact.php">Contact</a></li> -->
				          <!-- <li class="menu-has-children"><a href="">Pages</a>
				            <ul>
								<li><a href="elements.html">elements</a></li>
								<li><a href="search.html">search</a></li>
								<li><a href="#">single</a></li>
				            </ul>
				          </li> -->
				          <?php if (isset($_SESSION['s_id'])) { ?>
							<li><a class="ticker-btn" href="./view-profile.php"><?php echo $student['s_name']; ?></a></li>				          				          
							<li><a class="ticker-btn" href="./controller/logout.php" onclick="return confirm('Are you sure, want to logout?')">Logout</a></li>				          				          
							<?php } else { ?>
						  <li><a class="ticker-btn" href="signup.php">Signup</a></li>
			
				          <li><a class="ticker-btn" href="login.php">Login</a></li>				          				          
				          <?php } ?>          				          
				        </ul>
				      </nav>
					 