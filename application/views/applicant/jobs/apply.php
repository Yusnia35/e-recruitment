<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Job Details</h5>
            </div>
            <div class="card-body">
                <h3><?= $job['title'] ?></h3>
                <hr>
                <h5>Description</h5>
                <p><?= nl2br($job['description']) ?></p>
                <h5 class="mt-4">Requirements</h5>
                <p><?= nl2br($job['requirements']) ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Apply for this Job</h5>
            </div>
            <div class="card-body">
                <?= form_open_multipart('applicant/apply/'.$job['id']) ?>
                    <div class="mb-3">
                        <label for="cv_file" class="form-label">Upload CV (PDF only, max 2MB)</label>
                        <input class="form-control" type="file" id="cv_file" name="cv_file" required accept=".pdf">
                    </div>
                    <div class="mb-3">
                        <label for="photo_file" class="form-label">Upload Photo (JPG/PNG, max 2MB)</label>
                        <input class="form-control" type="file" id="photo_file" name="photo_file" required accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Photo will be automatically resized to 300x300.</small>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Submit Application</button>
                </form>
            </div>
        </div>
    </div>
</div>
