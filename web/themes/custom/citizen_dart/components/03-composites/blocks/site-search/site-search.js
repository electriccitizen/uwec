(function(Drupal, once) {
	// shows/hides the header search panel
	function setHeaderSearchVisible(visible){
		let panel = document.getElementById('site-search-panel');
		let headerIcon = document.querySelector('.site-search-icon');

		if(visible){
			panel.classList.add('expanded');
			panel.setAttribute('aria-hidden', 'false');
			headerIcon.classList.add('close-search');
			headerIcon.querySelector('span').innerHTML = 'Close search';

			// auto focus on the search input
			setTimeout(function(){
				document.getElementById('site-search-input').focus();
			}, 100);
		}else{
			panel.classList.remove('expanded');
			panel.setAttribute('aria-hidden', 'true');
			headerIcon.classList.remove('close-search');
			headerIcon.querySelector('span').innerHTML = 'Search';
		}
	}

	Drupal.behaviors.siteSearch = {
		attach: function (context, settings) {
			once('site-search', '.block-citizen-custom-site-search', context).forEach(function(block){
				let panel = document.getElementById('site-search-panel');
				let icon = document.querySelector('.site-search-icon');

				// close panel on focus out
				panel.addEventListener('focusout', (event)=>{
					if(!ele.contains(event.relatedTarget)){
						setHeaderSearchVisible(false);
					}
				});

				// close the header search if they click out
				document.addEventListener('click', function(e){
					// ignore this if it's already closed
					if(panel.ariaHidden === 'true') return;

					// ignore this if we are clicking the open/close button
					if(e.target.classList.contains('site-search-icon')) return;

					// if this click is outside the search panel, close
					if(!panel.contains(e.target)){
						setHeaderSearchVisible(false);
					}
				});

				// toggle nav on click on search icon (or close search icon)
				icon.addEventListener('click', (e)=>{
					e.preventDefault();
					if(panel.ariaHidden === 'true'){
						setHeaderSearchVisible(true);
					} else {
						setHeaderSearchVisible(false);
					}
				});
			});
		}
	}
})(Drupal, once);
