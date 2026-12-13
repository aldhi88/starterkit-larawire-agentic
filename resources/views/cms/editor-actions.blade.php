<div class="cms-header-actions">
    @include('starter-shared::cms.editor-submit')
    @include('starter-shared::components.back-link', ['backUrl' => route($cmsResource->managementIndexRoute())])
</div>
