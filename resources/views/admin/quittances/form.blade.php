<div class="row">
    <div class="mb-3 col-lg-12">
        <label for="file" class="form-label">Fichier PDF <span class="text-danger">*</span></label>
        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" id="file" accept=".pdf" required>
        @error('file')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    {{-- Conteneur pour la prévisualisation du PDF --}}
    <div id="pdf-preview" style="margin-top: 20px; display: none;">
        <iframe id="pdf-frame" style="width: 100%; height: 600px;" frameborder="0"></iframe>
    </div>
</div>