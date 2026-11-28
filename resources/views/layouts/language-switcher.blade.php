<div class="relative inline-block w-full text-gray-700 mx-4">
    <form action="{{ route('locale.change') }}" method="POST">
        @csrf
        <select name="locale" onchange="this.form.submit()" class="w-full px-4 py-2 pr-8 leading-tight text-gray-700 bg-gray-200 border border-gray-200 rounded appearance-none focus:outline-none focus:bg-white shadow-md">
            <option value="en"{{ app()->getLocale() == 'en' ? ' selected' : '' }}>English</option>
            <option value="pa"{{ app()->getLocale() == 'pa' ? ' selected' : '' }}>پښتو</option>
            <option value="da"{{ app()->getLocale() == 'da' ? ' selected' : '' }}>دری</option>
        </select>
    </form>
</div>

