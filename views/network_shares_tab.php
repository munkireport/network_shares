<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/network_shares/network_shares" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<h2><i class="fa fa-share-alt"></i> <span data-i18n="network_shares.clienttab"></span></h2>

<div id="network_shares-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
<!-- Content target — must not reuse the pane id (network_shares-tab) or .html() wipes the title -->
<div id="network_shares-view"></div>

<script>
$(document).on('appReady', function(){
	var esc = function(value) {
		return $('<div>').text(value == null ? '' : String(value)).html();
	};

	$.getJSON(appUrl + '/module/network_shares/get_data/' + serialNumber, function(data){
                
        // Check if we have data
        if(!data[0]){
            $('#network_shares-msg').removeAttr('data-i18n').text(i18n.t('network_shares.noshares'));
            $('#network_shares-cnt').text("0");
            
        } else {

            // Hide
            $('#network_shares-msg').removeAttr('data-i18n').text('');

            // Set count of network shares
            $('#network_shares-cnt').text(data.length);
            var skipThese = ['id','name','serial_number'];
            var tabHtml = [];
            $.each(data, function(i,d){

                // Generate rows from data
                var rows = ''
                for (var prop in d){
                    // Skip skipThese
                    if(skipThese.indexOf(prop) == -1){
                        if(prop == 'automounted' && d[prop] == 1){
                           rows = rows + '<tr><th>'+esc(i18n.t('network_shares.'+prop))+'</th><td>'+esc(i18n.t('yes'))+'</td></tr>';
                        }
                        else if(prop == 'automounted' && d[prop] == 0){
                           rows = rows + '<tr><th>'+esc(i18n.t('network_shares.'+prop))+'</th><td>'+esc(i18n.t('no'))+'</td></tr>';
                        } 
                        else if(prop == 'name'){
                           rows = rows + '<tr><th>'+esc(i18n.t('name'))+'</th><td>'+esc(d[prop])+'</td></tr>';
                        } 
                        else if(prop == 'mntfromname'){
                           rows = rows + '<tr><th>'+esc(i18n.t('path'))+'</th><td>'+esc(d[prop])+'</td></tr>';
                        } 
                        else if(prop == 'fstypename'){
                           rows = rows + '<tr><th>'+esc(i18n.t('type'))+'</th><td>'+esc(d[prop])+'</td></tr>';
                        } 
                        else {
                            rows = rows + '<tr><th>'+esc(i18n.t('network_shares.'+prop))+'</th><td>'+esc(d[prop])+'</td></tr>';
                        }
                    }
                }
                tabHtml.push(
                    '<h4><i class="fa fa-folder-open"></i> ' + esc(d.name) + '</h4>' +
                    '<div class="table-responsive" style="max-width:850px;">' +
                        '<table class="table table-striped table-condensed"><tbody>' + rows + '</tbody></table>' +
                    '</div>'
                );
            })
            $('#network_shares-view').html(tabHtml.join(''));
        }
	}).fail(function() {
		$('#network_shares-msg').removeAttr('data-i18n').text(i18n.t('no_data'));
	});
});
</script>
