@extends('admin.layouts.app')

@section('content')
	<div class="modal fade" id="addOrderModalside">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Add Menus</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>
				<div class="modal-body">
					<form>
						<div class="form-group mb-3">
							<label class="form-label">Food Name</label>
							<input type="text" class="form-control">
						</div>
						<div class="form-group mb-3">
							<label class="form-label">Order Date</label>
							<input class="form-control" type="text" id="datepicker">
						</div>
						<div class="form-group mb-3">
							<label class="form-label">Food Price</label>
							<input type="text" class="form-control">
						</div>
						<div class="form-group">
							<button type="button" class="btn btn-primary">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="page-titles">
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="javascript:void(0)">Shop</a></li>
			<li class="breadcrumb-item active"><a href="javascript:void(0)">Product Detail</a></li>
		</ol>
	</div>

	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-xl-3 col-lg-6 col-md-12 col-xxl-5">
							<!-- Tab panes -->
							<div class="tab-content" id="myTabContent">
								<div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
									<img class="img-fluid rounded" src="{{ asset('assets/images/product/1.jpg') }}" alt="/">
								</div>
								<div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
									<img class="img-fluid rounded" src="{{ asset('assets/images/product/2.jpg') }}" alt="/">
								</div>
								<div class="tab-pane fade" id="contact-tab-pane" role="tabpanel" aria-labelledby="contact-tab" tabindex="0">
									<img class="img-fluid rounded" src="{{ asset('assets/images/product/3.jpg') }}" alt="/">
								</div>
								<div class="tab-pane fade" id="end-tab-pane" role="tabpanel" aria-labelledby="end-tab" tabindex="0">
									<img class="img-fluid rounded" src="{{ asset('assets/images/product/3.jpg') }}" alt="/">
								</div>
							</div>

							<div class="tab-slide-content new-arrival-product mb-4 mb-xl-0">
								<!-- Nav tabs -->
								<ul class="nav nav-tabs slide-item-list mt-3" id="myTab" role="tablist">
									<li class="nav-item" role="presentation">
										<a href="javascript:void(0)" class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" role="tab" aria-controls="home-tab-pane" aria-selected="true">
											<img class="img-fluid me-2 rounded" src="{{ asset('assets/images/tab/1.jpg') }}" alt="/" width="50">
										</a>
									</li>
									<li class="nav-item" role="presentation">
										<a href="javascript:void(0)" class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" role="tab" aria-controls="profile-tab-pane" aria-selected="false">
											<img class="img-fluid me-2 rounded" src="{{ asset('assets/images/tab/2.jpg') }}" alt="/" width="50">
										</a>
									</li>
									<li class="nav-item" role="presentation">
										<a href="javascript:void(0)" class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-tab-pane" role="tab" aria-controls="contact-tab-pane" aria-selected="false">
											<img class="img-fluid me-2 rounded" src="{{ asset('assets/images/tab/3.jpg') }}" alt="/" width="50">
										</a>
									</li>
									<li class="nav-item" role="presentation">
										<a href="javascript:void(0)" class="nav-link" id="end-tab" data-bs-toggle="tab" data-bs-target="#end-tab-pane" role="tab" aria-controls="end-tab-pane" aria-selected="false">
											<img class="img-fluid rounded" src="{{ asset('assets/images/tab/4.jpg') }}" alt="/" width="50">
										</a>
									</li>
								</ul>
							</div>
						</div>

						<!--Tab slider End-->
						<div class="col-xl-9 col-lg-6 col-md-12 col-xxl-7 col-sm-12">
							<div class="product-detail-content">
								<!--Product details-->
								<div class="new-arrival-content pr">
									<h4>Waffles</h4>
									<div class="comment-review star-rating">
										<ul>
											<li><i class="fa fa-star"></i></li>
											<li><i class="fa fa-star"></i></li>
											<li><i class="fa fa-star"></i></li>
											<li><i class="fa-solid fa-star-half-stroke"></i></li>
											<li><i class="fa-solid fa-star-half-stroke"></i></li>
										</ul>
										<span class="review-text">(34 reviews) / </span><a class="product-review" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#reviewModal">Write a review?</a>
									</div>
									<div class="d-table mb-2">
										<p class="price float-start d-block">Rp. 50.000</p>
									</div>
									<p>Status Ketersediaan: <span class="item"> Tersedia (stok terbatas) <i class="fa fa-check-circle text-success"></i></span></p>
                                    <p>Kode Produk: <span class="item">0405689</span> </p>
                                    <p>Toko : <span class="item">NAZÉ</span></p>
									<p>Product tags:&nbsp;&nbsp;
										<span class="badge badge-success light">Cheese</span>
										<span class="badge badge-success light">Bread</span>
										<span class="badge badge-success light">Garlic</span>
										<span class="badge badge-success light">Vegies</span>
									</p>
									<p class="text-content">Wafel renyah di luar dan lembut di dalam yang disajikan dengan isian gurih-manis, cocok sebagai menu mengenyangkan maupun camilan.</p>
										<!--Quantity start-->
										<div class="col-2 px-0 mb-3 me-3">
											<input type="number" name="num" class="form-control input-btn input-number" value="1">
										</div>
										<!--Quantity End-->
										<div class="shopping-cart mb-3 me-3">
											<a class="btn btn-primary" href="javascript:void(0)"><i class="fa fa-shopping-basket me-2"></i>masukkan keranjang</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- review -->
		<div class="modal fade" id="reviewModal">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Review</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
					</div>
					<div class="modal-body">
						<form>
							<div class="text-center mb-4">
								<img class="img-fluid rounded" width="78" src="{{ asset('assets/images/avatar/1.jpg') }}" alt="DexignZone">
							</div>
							<div class="form-group">
								<div class="rating-widget mb-4 text-center">
									<!-- Rating Stars Box -->
									<div class="rating-stars">
										<ul id="stars">
											<li class="star" title="Poor" data-value="1"><i class="fa fa-star fa-fw"></i></li>
											<li class="star" title="Fair" data-value="2"><i class="fa fa-star fa-fw"></i></li>
											<li class="star" title="Good" data-value="3"><i class="fa fa-star fa-fw"></i></li>
											<li class="star" title="Excellent" data-value="4"><i class="fa fa-star fa-fw"></i></li>
											<li class="star" title="WOW!!!" data-value="5"><i class="fa fa-star fa-fw"></i></li>
										</ul>
									</div>
								</div>
							</div>
							<div class="form-group mb-3">
								<textarea class="form-control" placeholder="Comment" rows="5"></textarea>
							</div>
							<button class="btn btn-success btn-block">RATE</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
     <div class="footer">
            <div class="copyright">
                <p>Copyright © Designed &amp; Developed by <a href="http://dexignzone.com/" target="_blank">DexignZone</a> 2023</p>
            </div>
        </div>
@endsection