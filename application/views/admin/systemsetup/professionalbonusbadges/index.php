<div class="row page-titles">

	<div class="col-md-5 align-self-center">

		<h4 class="text-themecolor">Professional Bonus Badges</h4>

	</div>

	<div class="col-md-7 align-self-center text-right">

		<div class="d-flex justify-content-end align-items-center">

			<ol class="breadcrumb">

				<li class="breadcrumb-item"><a href="<?php echo base_url() . 'admin/dashboard'; ?>">Home</a></li>

				<li class="breadcrumb-item active">Professional Bonus Badges</li>

			</ol>

		</div>

	</div>
</div>

<div class="row">

	<div class="col-12">

		<div class="card">

			<div class="card-body">

				<div class="table-responsive no_sccroll m-t-40">

					<h4 class="card-title">Professional Bonus Badges</h4>

					<?php if ($this->session->flashdata('error')): ?>
						<div class="alert alert-danger alert-dismissible">
							<strong>Error: </strong> <?= $this->session->flashdata('error'); ?>
						</div>
					<?php endif; ?>

					<?php if ($this->session->flashdata('success')): ?>
						<div class="alert alert-success alert-dismissible">
							<strong>Success: </strong> <?= $this->session->flashdata('success'); ?>
						</div>
					<?php endif; ?>


					<form action="" method="post">

						<table class="table fullwidth no_padd" border="1">
							<thead>
								<tr>
									<th>Credit Type</th>
									<th>Description</th>
									<th>Value (%)</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($result)) { ?>
									<?php foreach ($result as $row) { ?>

										<tr>
											<td><?php echo $row['credit_type']; ?></td>
											<td><?php 
												$desc = $row['description'];

												if (strpos($desc, '{{months}}') !== false) {
													$desc = str_replace('{{months}}', $rolling_months, $desc);
												}
												if (strpos($desc, '{{count}}') !== false) {
													$desc = str_replace('{{count}}', $row['count'], $desc);
												}
												echo $desc;
											?></td>
											<td>
												<div style="position: relative; display: inline-block;">

													<!-- Hidden ID -->
													<input type="hidden" name="id[]" value="<?php echo $row['id'] ?>">
<!-- 
													<input type="number"
														name="score_value[]"
														value="<?//php echo $row['score_value'] ?>"
														min="0" max="100" step="1"
														style="padding-right: 20px; width: 80px;"> -->
														<input type="number"
														name="score_value[]"
														value="<?php echo $row['score_value'] ?>"
														min="0"
														step="1"
														oninput="this.value = this.value < 0 ? 0 : this.value"
														required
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
						        <div class="row">
									<div class="col-md-12 text-right">
										<button type="submit" class="btn btn-success mt-3">Save Changes</button>
									</div>
								</div>


								<?php } ?>

					</form>



					</table>


				</div>

			</div>

		</div>

	</div>

</div>

<script>
    setTimeout(function () {
        $(".alert").fadeOut("slow");
    }, 3000);
</script>
