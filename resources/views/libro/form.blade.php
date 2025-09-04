<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="titulo" class="form-label">{{ __('Titulo') }}</label>
            <input type="text" name="Titulo" class="form-control @error('Titulo') is-invalid @enderror" value="{{ old('Titulo', $libro?->Titulo) }}" id="titulo" placeholder="Titulo">
            {!! $errors->first('Titulo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="autor" class="form-label">{{ __('Autor') }}</label>
            <input type="text" name="Autor" class="form-control @error('Autor') is-invalid @enderror" value="{{ old('Autor', $libro?->Autor) }}" id="autor" placeholder="Autor">
            {!! $errors->first('Autor', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="año" class="form-label">{{ __('Año') }}</label>
            <input type="date" name="Año" class="form-control @error('Año') is-invalid @enderror" value="{{ old('Año', $libro?->Año) }}" id="año" placeholder="Año">
            {!! $errors->first('Año', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
    <div class="form-group mb-2 mb20"> 
        <label for="categoria" class="form-label">{{ __('Categoria') }}</label> 
        <input type="text" name="Categoria" class="form-control @error('Categoria') is-invalid @enderror" value="{{ old('Categoria', $libro?->Categoria) }}" id="categoria" placeholder="Categoria"> {!! $errors->first('Categoria', '
            <div class="invalid-feedback" role="alert">
            <strong>:message</strong></div>') !!} </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Aceptar') }}</button>
    </div>
</div>