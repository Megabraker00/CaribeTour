<datalist id="nationalities">
    @foreach (\App\Support\Countries::names() as $country)
        <option value="{{ $country }}"></option>
    @endforeach
</datalist>
