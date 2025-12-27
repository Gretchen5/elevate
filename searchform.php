<?php

/**
 * The template for displaying search forms.
 */
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
	<div class="input-group mb-3 pb-1">
		<input type="text" name="s" class="form-control text-1" placeholder="<?php esc_attr_e('Search', 'elevate'); ?>" />
		<button type="submit" class="btn btn-secondary text-1 p-2" name="submit"><?php esc_html_e('Search', 'elevate'); ?><i class="fas fa-search m-2"></i></button>
	</div><!-- /.input-group -->
</form>