<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Field Performance Levels</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Field Performance Levels</li>

			</ol>

		</div>

	</div>
</div>

<?php echo $notification; ?>


<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				<div class="table-responsive no_sccroll m-t-40">

					<h4 class="card-title">Global Performance Settings - Field Performance Levels.</h4>


					<form action="<?php echo base_url('admin/systemsetup/fieldperformancelevels/fieldperformance/update'); ?>" method="post">

						<table class="table fullwidth no_padd" border="1">
							<thead>
								<tr>
									<th> Field Performance Levels</th>
									<th>Value (%)</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($levels)) { ?>
									<?php foreach ($levels as $row) { ?>
										<tr>
											<td><?php echo $row['level_name'] ?></td>
											<td>
												<div style="position: relative; display: inline-block;">

													<!-- Hidden ID -->
													<input type="hidden" name="id[]" value="<?php echo $row['id'] ?>">

													<input type="number"
														name="level_value[]"
														value="<?php echo $row['level_value'] ?>"
														min="0" max="100" step="1"
														style="padding-right: 20px; width: 80px;">
													<span style="position: absolute; right:5px; top:50%; transform:translateY(-50%);">%</span>
												</div>
											</td>
										</tr>
									<?php } ?>
								<?php } else { ?>
									<tr>
										<td colspan="2" class="text-center">No Data Found</td>
									</tr>
								<?php } ?>
							</tbody>
						</table>

						

						<?php if($checkpermission){ ?>

									<button type="submit" class="btn btn-success mt-3">Save Changes</button>

								<?php } ?>

					</form>



					</table>


				</div>

			</div>

		</div>

	</div>

</div>