// Character counter for room name
$('#roomName').on('input', function() {
    const length = $(this).val().length;
    $('#nameCount').text(length);
    updatePreview();
});

// Character counter for description
$('#roomDescription').on('input', function() {
    const length = $(this).val().length;
    $('#descCount').text(length);
    updatePreview();
});

// Sync max members input and range
$('#maxMembers').on('input', function() {
    const value = $(this).val();
    $('#maxMembersRange').val(value);
    updatePreview();
});

function syncMaxMembers(value) {
    $('#maxMembers').val(value);
    updatePreview();
}

// Select room type
function selectRoomType(type, element) {
    $('.room-type-card').removeClass('active');
    $(element).addClass('active');
    $(element).find('input[type="radio"]').prop('checked', true);
    updatePreview();
}

// Preview avatar
function previewAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#roomAvatarPreview').html(`<img src="${e.target.result}" alt="Avatar">`);
        };
        reader.readAsDataURL(file);
    }
}

// Update preview
function updatePreview() {
    const name = $('#roomName').val() || 'Tên phòng';
    const desc = $('#roomDescription').val() || 'Mô tả phòng chat...';
    const type = $('input[name="type"]:checked').val() || 'PUBLIC';
    const maxMembers = $('#maxMembers').val() || '100';

    $('#previewName').text(name);
    $('#previewDesc').text(desc);
    $('#previewType').text(type);
    $('#previewMaxMembers').text(maxMembers);
}

// Form validation
$('#createRoomForm').on('submit', function(e) {
    const name = $('#roomName').val().trim();
    
    if (name.length < 3) {
        e.preventDefault();
        alert('Tên phòng phải có ít nhất 3 ký tự');
        $('#roomName').focus();
        return false;
    }

    if (name.length > 100) {
        e.preventDefault();
        alert('Tên phòng không được vượt quá 100 ký tự');
        $('#roomName').focus();
        return false;
    }

    // Show loading
    $(this).find('button[type="submit"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang tạo...');
});

// Initialize
$(document).ready(function() {
    updatePreview();
});
