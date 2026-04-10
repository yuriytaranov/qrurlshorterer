<?php
use yii\helpers\Url;
$this->title = 'QR Url Shortener';
?>

    <div class="site-index">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Создать ссылку</h3>
                    </div>
                    <div class="panel-body">
                        <div class="input-group">
                            <input type="text" id="url-input" class="form-control input-lg"
                                   placeholder="https://example.com" autocomplete="off">
                            <span class="input-group-btn">
                            <button class="btn btn-primary btn-lg" id="submit-btn">Создать</button>
                        </span>
                        </div>
                        <div id="error-message" class="alert alert-danger" style="display:none; margin-top:15px;"></div>
                    </div>
                </div>

                <div id="result" style="display:none;">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <h3 class="panel-title">Короткая ссылка</h3>
                        </div>
                        <div class="panel-body text-center">
                            <div id="qr-container" class="qr-code"></div>
                            <div class="short-url">
                                <h4>
                                    <a href="#" id="short-url-link" target="_blank"></a>
                                </h4>
                                <button class="btn btn-sm btn-info" id="copy-btn">Копировать</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
$csrfToken = Yii::$app->request->csrfToken;
$ajaxCreateUrl = Url::toRoute('url/create-short-url');
$js = <<<JS
$('#submit-btn').on('click', function() {
    var url = $('#url-input').val();
    
    if (!url) {
        showError('Введите URL');
        return;
    }
    
    $('#submit-btn').prop('disabled', true).text('Проверка...');
    $('#error-message').hide();
    $('#result').hide();
    
    $.ajax({
        url: '$ajaxCreateUrl',
        type: 'POST',
        data: {
            url: url,
            _csrf: '$csrfToken'
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#short-url-link').attr('href', response.short_url).text(response.short_url);
                $('#qr-container').html('<img src="' + response.qr_code + '" alt="QR Code">');
                $('#result').fadeIn();
                
                $('#url-input').val('');
            } else {
                showError(response.error);
            }
        },
        error: function() {
            showError('Ошибка сервера');
        },
        complete: function() {
            $('#submit-btn').prop('disabled', false).text('ОК');
        }
    });
});

function showError(message) {
    $('#error-message').text(message).fadeIn();
    setTimeout(function() {
        $('#error-message').fadeOut();
    }, 5000);
}

$('#copy-btn').on('click', function() {
    var copyText = $('#short-url-link').text();
    navigator.clipboard.writeText(copyText).then(function() {
        alert('Ссылка скопирована!');
    });
});

$('#url-input').on('keypress', function(e) {
    if (e.which === 13) {
        $('#submit-btn').click();
    }
});
JS;

$this->registerJs($js);
?>