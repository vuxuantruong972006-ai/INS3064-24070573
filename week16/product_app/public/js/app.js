// Homework 15: progressive enhancement with jQuery AJAX.
// The original server-rendered forms remain usable if jQuery is unavailable.
document.addEventListener('submit', function (event) {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});
(function ($) {
    'use strict';
    if (!$) return;
    $(function () {
        const dashboard = $('#product-dashboard');
        if (!dashboard.length) return;
        const rows = $('#product-rows'), filters = $('#product-filters');
        const modal = $('#product-modal'), form = $('#ajax-product-form');
        const token = $('meta[name="csrf-token"]').attr('content');
        let page = Number(dashboard.data('page')) || 1;
        let timer, noticeTimer, currentRequest, version = 0;
        const endpoint = (route, params) => 'index.php?' + $.param($.extend({route:route},params||{}));
        $.ajaxSetup({dataType:'json', headers:{'X-Requested-With':'XMLHttpRequest','X-CSRF-Token':token}});
        $(document).on('ajaxStart', () => $('#ajax-spinner').prop('hidden',false));
        $(document).on('ajaxStop', () => $('#ajax-spinner').prop('hidden',true));
        function notify(message, error) {
            clearTimeout(noticeTimer);
            $('#ajax-notice').attr('class',error?'error':'flash').text(message).prop('hidden',false);
            noticeTimer=setTimeout(()=>$('#ajax-notice').prop('hidden',true),4500);
        }
        function failure(xhr) {
            return xhr.responseJSON && xhr.responseJSON.message || 'Something went wrong. Please try again.';
        }
        function filtersData() {return {search:$('#search-input').val(),category_id:$('#category-filter').val()};}
        // Build elements using text(), not raw HTML, to prevent XSS.
        function productRow(p) {
            const tr=$('<tr>').attr('data-id',p.id);
            const image=$('<td>');
            if (p.image && /^[a-f0-9]{32}\.(jpg|jpeg|png|gif)$/.test(p.image)) {
                image.append($('<img>').addClass('thumb').attr({src:'uploads/'+encodeURIComponent(p.image),alt:p.name}));
            } else image.append($('<span>').addClass('placeholder').text('No image'));
            tr.append(image,$('<td>').append($('<a>').attr('href',endpoint('products/show',{id:p.id})).text(p.name)),
                $('<td>').text(p.category_name||'Uncategorized'),$('<td>').text('$'+Number(p.price).toFixed(2)),
                $('<td>').addClass('actions').append($('<a>').attr('href',endpoint('products/edit',{id:p.id})).text('Edit'),
                    $('<button>').attr('type','button').addClass('danger ajax-delete').text('Delete')));
            return tr;
        }
        function render(data) {
            page=data.page; rows.empty();
            if (!data.products.length) rows.append($('<tr>').append($('<td>').attr('colspan',5).text('No matching products.')));
            data.products.forEach(p=>rows.append(productRow(p)));
            $('#product-count').text(data.total+' products found');
            const nav=$('#product-pagination').empty().append($('<span>').text('Page '+page+' of '+data.pages));
            function link(label,n,disabled) {
                if(disabled) return $('<span>').text(label);
                return $('<a>').attr({'href':endpoint('products',{search:$('#search-input').val(),category:$('#category-filter').val(),page:n}),'data-page':n}).text(label);
            }
            nav.append(link('Previous',page-1,page===1));
            for(let n=1;n<=data.pages;n++) {const a=link(n,n,false); if(n===page)a.addClass('current').attr('aria-current','page');nav.append(a);}
            nav.append(link('Next',page+1,page===data.pages));
        }
        function loadProducts(targetPage=1) {
            const requestVersion=++version;
            if(currentRequest) currentRequest.abort();
            currentRequest=$.ajax({url:endpoint('api/products'),method:'GET',data:$.extend(filtersData(),{page:targetPage})})
                .done(response=>{if(requestVersion!==version)return;if(response.success && response.data && Array.isArray(response.data.products)) render(response.data);else notify('Unexpected response. Please try again.',true);})
                .fail((xhr,status)=>{if(status!=='abort' && requestVersion===version)notify(failure(xhr),true);});
        }
        $('#search-input').on('input',function(){clearTimeout(timer);timer=setTimeout(()=>loadProducts(1),300);});
        $('#category-filter').on('change',()=>{clearTimeout(timer);loadProducts(1);});
        filters.on('submit',e=>{e.preventDefault();clearTimeout(timer);loadProducts(1);});
        $('#product-pagination').on('click','a[data-page]',function(e){e.preventDefault();clearTimeout(timer);loadProducts(Number($(this).data('page')));});
        function closeModal(){modal.prop('hidden',true);$('body').removeClass('modal-open');$('#add-product-link').trigger('focus');}
        $('#add-product-link').on('click',e=>{e.preventDefault();form[0].reset();$('#product-errors').prop('hidden',true).empty();modal.prop('hidden',false);$('body').addClass('modal-open');$('#ajax-name').trigger('focus');});
        $('#close-product-modal').on('click',closeModal);
        $(document).on('keydown',e=>{if(e.key==='Escape'&&!modal.prop('hidden')&&!form.find('button[type=submit]').prop('disabled'))closeModal();});
        form.on('submit',function(e){
            e.preventDefault();const button=form.find('button[type=submit]').prop('disabled',true);
            const errorBox=$('#product-errors').empty().prop('hidden',true);
            $.ajax({url:endpoint('api/products'),method:'POST',data:new FormData(this),processData:false,contentType:false})
                .done(response=>{
                    if(!response.success){errorBox.text(response.message||'Unable to save.').prop('hidden',false);return;}
                    closeModal();notify(response.message,false);
                    // Reset filters so the new product appears immediately on page 1.
                    clearTimeout(timer);$('#search-input').val('');$('#category-filter').val('0');loadProducts(1);
                }).fail(xhr=>{
                    const response=xhr.responseJSON;
                    if(response&&response.errors&&Object.keys(response.errors).length){Object.values(response.errors).forEach(message=>errorBox.append($('<p>').text(message)));errorBox.prop('hidden',false);}
                    else errorBox.text(failure(xhr)).prop('hidden',false);
                }).always(()=>button.prop('disabled',false));
        });
        rows.on('click','.ajax-delete',function(){
            if(!window.confirm('Delete this product?'))return;
            const row=$(this).closest('tr'),id=row.attr('data-id'),button=$(this).prop('disabled',true);
            $.ajax({url:endpoint('api/products/'+id),method:'DELETE'})
                .done(response=>{if(response.success){notify(response.message,false);row.fadeOut(250,function(){row.remove();loadProducts(page);});}else notify(response.message,true);})
                .fail(xhr=>notify(failure(xhr),true)).always(()=>button.prop('disabled',false));
        });
        // Populate category selectors from the JSON endpoint; existing HTML is fallback.
        $.ajax({url:endpoint('api/categories'),method:'GET'}).done(response=>{
            if(!response.success||!Array.isArray(response.data))return;
            const selected=$('#category-filter').val();
            const filter=$('#category-filter').empty().append($('<option>').val('0').text('All categories'));
            const select=$('#ajax-category').empty().append($('<option>').val('').text('Uncategorized'));
            response.data.forEach(c=>{filter.append($('<option>').val(c.id).text(c.name));select.append($('<option>').val(c.id).text(c.name));});
            filter.val(selected||'0');
        }).fail(xhr=>notify(failure(xhr),true));
        loadProducts(page);
    });
})(window.jQuery);
