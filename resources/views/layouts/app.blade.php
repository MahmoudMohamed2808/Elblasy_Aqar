{{-- Public layout dispatcher.
     Every public view keeps extending "layouts.app"; the resolved interface
     version (see app/Support/UiMode.php) decides which real layout renders.
     Sections defined by child views are passed through the parent layout. --}}
@extends($uiMode === 'mobile' ? 'layouts.mobile' : 'layouts.desktop')
