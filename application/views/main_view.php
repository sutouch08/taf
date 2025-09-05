<?php $this->load->view('include/header_mobile'); ?>
<?php $this->load->view('include/extra-menu'); ?>
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 padding-5 text-center">
		<h1>Hello! <?php echo get_cookie('displayName'); ?></h1>
		<h5>Good to see you here</h5>
	</div>
	<div class="divider-hidden"></div>
	<div class="divider"></div>
</div>
<div class="row">
	<div class="menu-box">
		<div class="menu-card" style="border-color: #2196F3; color:#2196F3;" onclick="goTo('jobs')">
			<span class="badge badge-danger">9</span>
			<span class="text-center">
				<i class="fa fa-tasks fa-2x"></i><br/>
				JOBS
			</span>
		</div>
		<div class="menu-card" style="border-color: #4CAF50; color:#4CAF50;" onclick="goTo('approval')">
			<span class="text-center">
				<i class="fa fa-check-square-o fa-2x"></i><br/>
				APPROVAL
			</span>
		</div>
		<div class="menu-card" style="border-color: #FF9800; color:#FF9800;" onclick="goTo('report')">
			<span class="text-center">
				<i class="fa fa-bar-chart fa-2x"></i><br/>
				REPORT
			</span>
		</div>
		<div class="menu-card" style="border-color: #00BCD4; color:#00BCD4;" onclick="goTo('account')">
			<span class="text-center">
				<i class="fa fa-dollar fa-2x"></i><br/>
				ACCOUNT
			</span>
		</div>
		<div class="menu-card" style="border-color: #673AB7; color:#673AB7;" onclick="goTo('customers')">
			<span class="text-center">
				<i class="fa fa-users fa-2x"></i><br/>
				CUSTOMERS
			</span>
		</div>
		<div class="menu-card" style="border-color: #607D8B; color:#607D8B;" onclick="goTo('items')">
			<span class="text-center">
				<i class="fa fa-cube fa-2x"></i><br/>
				Items
			</span>
		</div>
		<div class="menu-card" style="border-color: #FF6D6D; color:#FF6D6D;" onclick="goTo('vehicles')">
			<span class="text-center">
				<i class="fa fa-truck fa-2x"></i><br/>
				VEHICLE
			</span>
		</div>
		<div class="menu-card" style="border-color: #3F51B5; color:#3F51B5;" onclick="goTo('users')">
			<span class="text-center">
				<i class="fa fa-user fa-2x"></i><br/>
				USERS
			</span>
		</div>
		<div class="menu-card not-show">
			<span class="text-center">
				<i class="fa fa-user fa-2x"></i><br/>
				USER
			</span>
		</div>
	</div>
</div>

<div class="pg-footer">
	<div class="pg-footer-inner">
		<div class="pg-footer-content text-right">
			<div class="footer-menu <?php echo $tab == 'home' ? 'active' : ''; ?>">
				<span class="pg-icon" onclick="goTo('main)">
					<i class="fa fa-home fa-2x"></i><span>Home</span>
				</span>
			</div>
			<div class="footer-menu <?php echo $tab == 'job' ? 'active' : ''; ?>">
				<span class="pg-icon" onclick="goTo('jobs')">
					<i class="fa fa-tasks fa-2x"></i><span>Jobs</span>
				</span>
			</div>

			<div class="footer-menu <?php echo $tab == 'approval' ? 'active' : ''; ?>">
				<span class="pg-icon" onclick="goTo('approval)">
					<i class="fa fa-check-square-o fa-2x"></i><span>Approval</span>
				</span>
			</div>

			<div class="footer-menu <?php echo $tab == 'account' ? 'active' : ''; ?>">
				<span class="pg-icon" onclick="goTo('account')">
					<i class="fa fa-dollar fa-2x"></i><span>Account</span>
				</span>
			</div>

			<div class="footer-menu">
				<span class="pg-icon" onclick="toggleExtraMenu()">
					<i class="fa fa-bars fa-2x"></i><span>More</span>
				</span>
			</div>
		</div>
		<input type="hidden" id="menu" value="hide" />
 </div>
</div>
<?php $this->load->view('include/footer_mobile'); ?>
