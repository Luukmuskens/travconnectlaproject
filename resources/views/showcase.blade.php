
@extends('layouts.app')

@section('content')
<div class="container py-5">
	<div class="card mx-auto" style="max-width: 700px;">
		<div class="card-header bg-white border-0">
			<ul class="nav nav-tabs nav-justified" id="showcaseTabs" role="tablist">
				<li class="nav-item" role="presentation">
					<button class="nav-link active d-flex flex-column align-items-center justify-content-center gap-1" id="step1-tab" data-bs-toggle="tab" data-bs-target="#step1" type="button" role="tab">
						<i class="bi bi-person-vcard-fill tab-icon"></i>
						<span>Step 1, General Information</span>
					</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link d-flex flex-column align-items-center justify-content-center gap-1" id="step2-tab" data-bs-toggle="tab" data-bs-target="#step2" type="button" role="tab">
						<i class="bi bi-link-45deg tab-icon"></i>
						<span>Step 2, Web Links</span>
					</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link d-flex flex-column align-items-center justify-content-center gap-1" id="step3-tab" data-bs-toggle="tab" data-bs-target="#step3" type="button" role="tab">
						<i class="bi bi-cloud-upload-fill tab-icon"></i>
						<span>Step 3, Upload Assets</span>
					</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link d-flex flex-column align-items-center justify-content-center gap-1" id="step4-tab" data-bs-toggle="tab" data-bs-target="#step4" type="button" role="tab">
						<i class="bi bi-chat-left-dots-fill tab-icon"></i>
						<span>Step 4, FAQ</span>
					</button>
				</li>
			</ul>
<style>
    .tab-icon {
        font-size: 1.7rem;
        color: #1a6aacff !important;
        margin-bottom: 2px;
    }
    
</style>
		</div>
        <div class="card-body">
            @if (!empty($data))
            <div class="alert alert-secondary" role="alert">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="me-2">Preview is geladen vanuit opgeslagen gegevens.</span>
                    <a href="/showcase/view" class="btn btn-sm btn-outline-primary">View My Showcase</a>
                </div>
            </div>
            @endif
			@if (session('status'))
				<div class="alert alert-success" role="alert">{{ session('status') }}</div>
			@endif
			<div class="alert alert-info d-flex align-items-center" role="alert">
				<span class="me-2"><i class="bi bi-info-circle"></i></span>
				<span>You are currently in preview mode. When you are satisfied with your showcase, tap the button to the right and you will be live.</span>
				<div class="form-check form-switch ms-auto">
					<input class="form-check-input" type="checkbox" id="previewSwitch" checked>
				</div>
			</div>
			<div class="tab-content mt-4" id="showcaseTabsContent">
				<div class="tab-pane fade show active" id="step1" role="tabpanel">
					<form action="/showcase" method="POST">
						@csrf
						<input type="hidden" name="step" value="1">
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Contact (First, Last)</label>
							<div class="col-sm-8"><input type="text" name="contact_name" class="form-control"></div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Company</label>
						<div class="col-sm-8"><input type="text" name="company" class="form-control"></div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Phone Number</label>
						<div class="col-sm-8"><input type="text" name="phone" class="form-control"></div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Email</label>
						<div class="col-sm-8"><input type="email" name="email" class="form-control"></div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Address 1</label>
						<div class="col-sm-8"><input type="text" name="address1" class="form-control"></div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Address 2</label>
						<div class="col-sm-8"><input type="text" name="address2" class="form-control"></div>
						</div>
                        <div class="mb-3 row">
							<label class="col-sm-4 col-form-label">ZIP code / postcode </label>
						<div class="col-sm-8"><input type="text" name="zip" class="form-control"></div>
						</div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">City</label>
						<div class="col-sm-8"><input type="text" name="city" class="form-control"></div>
                        </div>
                        <div class="mb-3 row">
							<label class="col-sm-4 col-form-label">state</label>
						<div class="col-sm-8"><input type="text" name="state" class="form-control"></div>
						</div>
						<div class="row justify-content-center mb-2">
							<div class="col-sm-8 offset-sm-4 d-flex align-items-center">
							<input type="checkbox" id="checkbox1" name="hide_city_state" value="1" class="form-check-input me-2">
								<label for="checkbox1" class="form-check-label"> Hide city and state</label>
							</div>
						</div>
						<div class="row justify-content-center mb-2">
							<div class="col-sm-8 offset-sm-4 d-flex align-items-center">
							<input type="checkbox" id="checkbox2" name="hide_logo" value="1" class="form-check-input me-2">
								<label for="checkbox2" class="form-check-label">Hide logo (BETA)</label>
							</div>
						</div>
						<div class="row justify-content-center mb-2">
							<div class="col-sm-8 offset-sm-4 d-flex align-items-center">
							<input type="checkbox" id="checkbox3" name="hide_map" value="1" class="form-check-input me-2">
								<label for="checkbox3" class="form-check-label">Hide map and address section</label>
							</div>
						</div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Country</label>
                            <div class="col-sm-8"><input type="text" class="form-control"></div>
                        </div>
						<!-- Toegevoegd: Main Category, Sub Category, Amenities, Description, Company Overview Description -->
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Main Category</label>
							<div class="col-sm-8">
								<select class="form-select" name="main_category">
									<option value="">Select Main Category</option>
									<!-- Opties toevoegen indien nodig -->
								</select>
							</div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Sub Category</label>
							<div class="col-sm-8">
								<select class="form-select" style="width: 60px;" name="sub_category">
									<option value=""> </option>
									<!-- Opties toevoegen indien nodig -->
								</select>
							</div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Amenities</label>
							<div class="col-sm-8">
								<span class="fw-bold">Please select all that apply to your product:</span>
								<!-- Hier zouden checkboxes voor amenities kunnen komen -->
							</div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Description</label>
							<div class="col-sm-8">
								<div class="mb-2">
									<textarea class="form-control" name="description" rows="5" placeholder="Start typing or copy and paste your description here. We recommend 500 words and find that the same description your company uses for their Facebook page typically suits this area perfectly!"></textarea>
								</div>
							</div>
						</div>
						<div class="mb-3 row">
							<label class="col-sm-4 col-form-label">Company Overview Description</label>
							<div class="col-sm-8">
								<div class="mb-2">
									<textarea class="form-control" name="overview" rows="3" placeholder="Start typing or copy and paste your company summary here. We recommend a maximum of 50 words that summarizes your company."></textarea>
								</div>
							</div>
						</div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">NEXT> </button>
                        </div>
					</form>
				</div>
				<div class="tab-pane fade" id="step2" role="tabpanel">
				<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">
    

			<form action="/showcase" method="POST">
				@csrf
				<input type="hidden" name="step" value="2">

        <!-- Website homepage -->
        <div class="mb-4">
            <label class="block font-medium mb-1">Website (homepage)</label>
            <input type="url" name="homepage" placeholder="https://"
                   class="w-full border rounded px-3 py-2">
        </div>

        <!-- Website reservation page -->
        <div class="mb-4">
            <label class="block font-medium mb-1">Website (reservation page, if available)</label>
            <input type="url" name="reservation" placeholder="https://"
                   class="w-full border rounded px-3 py-2">
        </div>

        <!-- Additional Videos -->
        <div class="mb-4">
            <label class="block font-medium mb-1">Additional Videos (Youtube or Vimeo)</label>
            
            <div class="flex space-x-2 mb-2">
                @for($i=1; $i<=4; $i++)
                    <button type="button"
                            class="px-3 py-1 border rounded {{ $i==1 ? 'color:#f37021' : '' }}">
                        {{ $i }}
                    </button>
                @endfor
            </div>

            <input type="url" name="video" placeholder="https://"
                   class="w-full border rounded px-3 py-2">
            <p class="text-sm text-gray-500 mt-1">
                Our system supports hosted videos from Vimeo and YouTube.
            </p>
        </div>

        <!-- Social Links -->
        <div class="mb-6">
            <label class="block font-medium mb-3">Link Social Accounts</label>

            <div class="grid grid-cols-4 gap-4 text-center">
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fab fa-facebook fa-2x text-blue-600"></i>
                    <span>Facebook</span>
                </button>
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fab fa-youtube fa-2x text-red-600"></i>
                    <span>YouTube</span>
                </button>
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fab fa-twitter fa-2x text-sky-500"></i>
                    <span>Twitter</span>
                </button>
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fab fa-instagram fa-2x text-pink-500"></i>
                    <span>Instagram</span>
                </button>
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fab fa-pinterest fa-2x text-red-500"></i>
                    <span>Pinterest</span>
                </button>
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fab fa-yelp fa-2x text-red-600"></i>
                    <span>Yelp</span>
                </button>
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fab fa-tiktok fa-2x text-black"></i>
                    <span>TikTok</span>
                </button>
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fab fa-vimeo fa-2x text-sky-400"></i>
                    <span>Vimeo</span>
                </button>
                <button type="button" class="p-3 border rounded flex flex-col items-center">
                    <i class="fas fa-question-circle fa-2x text-gray-600"></i>
                    <span>Other</span>
                </button>
            </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Save
        </button>
	</form>
	</div>
 
				</div>
				<div class="tab-pane fade" id="step3" role="tabpanel">
					<form action="/showcase" method="POST" enctype="multipart/form-data">
						@csrf
						<input type="hidden" name="step" value="3">
						<div class="mb-3">
							<label class="form-label">Logo (PNG/JPG/SVG)</label>
							<input type="file" name="logo" class="form-control" accept=".png,.jpg,.jpeg,.svg">
						</div>
						<div class="mb-3">
							<label class="form-label">Gallery Images (meerdere)</label>
							<input type="file" name="gallery[]" class="form-control" accept=".png,.jpg,.jpeg" multiple>
							<div class="form-text">Kies 1-10 afbeeldingen voor je showcase.</div>
						</div>
						<div class="mb-3">
							<label class="form-label">Brochure / PDF (optioneel)</label>
							<input type="file" name="brochure" class="form-control" accept=".pdf">
						</div>
						<div class="d-flex justify-content-end">
							<button type="submit" class="btn btn-primary">UPLOAD &gt;</button>
						</div>
					</form>
				</div>
				<div class="tab-pane fade" id="step4" role="tabpanel">
					<form action="/showcase" method="POST">
						@csrf
						<input type="hidden" name="step" value="4">
						<div class="mb-3">
							<label class="form-label">FAQ Item 1 - Vraag</label>
							<input type="text" name="faq[0][q]" class="form-control" placeholder="Voorbeeld: Wat zijn de check-in tijden?">
						</div>
						<div class="mb-3">
							<label class="form-label">FAQ Item 1 - Antwoord</label>
							<textarea name="faq[0][a]" rows="3" class="form-control" placeholder="Antwoord..."></textarea>
						</div>
						<hr>
						<div class="mb-3">
							<label class="form-label">FAQ Item 2 - Vraag</label>
							<input type="text" name="faq[1][q]" class="form-control" placeholder="Vraag...">
						</div>
						<div class="mb-3">
							<label class="form-label">FAQ Item 2 - Antwoord</label>
							<textarea name="faq[1][a]" rows="3" class="form-control" placeholder="Antwoord..."></textarea>
						</div>
						<hr>
						<div class="mb-3">
							<label class="form-label">FAQ Item 3 - Vraag</label>
							<input type="text" name="faq[2][q]" class="form-control" placeholder="Vraag...">
						</div>
						<div class="mb-3">
							<label class="form-label">FAQ Item 3 - Antwoord</label>
							<textarea name="faq[2][a]" rows="3" class="form-control" placeholder="Antwoord..."></textarea>
						</div>
						<div class="d-flex justify-content-end">
							<button type="submit" class="btn btn-primary">SAVE FAQ &gt;</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
