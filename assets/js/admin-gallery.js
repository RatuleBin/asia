/* Interactive Project Gallery picker & reorder helper for WP Admin */
(function ($) {
  "use strict";

  var frame;
  var $list = $("#dcsGalleryList");
  if (!$list.length) return;

  var stages =
    (window.dcsAdminGallery && window.dcsAdminGallery.stages) || [
      "Before",
      "During",
      "After",
      "Framing",
      "Exterior",
      "Finished"
    ];

  function buildItem(att) {
    var thumb =
      (att.sizes && att.sizes.thumbnail && att.sizes.thumbnail.url) ||
      (att.sizes && att.sizes.medium && att.sizes.medium.url) ||
      att.url;
    var w = att.width || 1600;
    var h = att.height || 1067;

    var $li = $('<li class="dcs-gallery-item"></li>');
    $li.append($('<img class="dcs-gallery-item__thumb" alt="">').attr("src", thumb));

    var $ctrl = $('<div class="dcs-gallery-item__controls"></div>');
    $ctrl.append(
      $('<input type="hidden" name="dcs_gallery[attachment_id][]">').val(att.id)
    );
    $ctrl.append($('<input type="hidden" name="dcs_gallery[src][]">').val(""));
    $ctrl.append($('<input type="hidden" name="dcs_gallery[w][]">').val(w));
    $ctrl.append($('<input type="hidden" name="dcs_gallery[h][]">').val(h));

    var $select = $('<select name="dcs_gallery[stage][]"></select>');
    stages.forEach(function (st) {
      var $opt = $("<option></option>").val(st).text(st);
      if (st === "After") $opt.prop("selected", true);
      $select.append($opt);
    });
    $ctrl.append($select);

    var $btns = $('<div class="dcs-gallery-item__btns"></div>');
    $btns.append(
      '<button type="button" class="button button-small dcs-move-up" title="Move earlier">&larr;</button>'
    );
    $btns.append(
      '<button type="button" class="button button-small dcs-move-down" title="Move later">&rarr;</button>'
    );
    $btns.append(
      '<button type="button" class="button button-small button-link-delete dcs-remove-photo">Remove</button>'
    );
    $ctrl.append($btns);

    $li.append($ctrl);
    return $li;
  }

  $("#dcsAddGalleryPhotos").on("click", function (e) {
    e.preventDefault();
    if (frame) {
      frame.open();
      return;
    }
    frame = wp.media({
      title:
        (window.dcsAdminGallery && window.dcsAdminGallery.title) ||
        "Select Project Gallery Photos",
      button: {
        text:
          (window.dcsAdminGallery && window.dcsAdminGallery.button) ||
          "Add to Gallery"
      },
      library: { type: "image" },
      multiple: "add"
    });

    frame.on("select", function () {
      var selection = frame.state().get("selection");
      selection.each(function (model) {
        $list.append(buildItem(model.toJSON()));
      });
    });

    frame.open();
  });

  $list.on("click", ".dcs-remove-photo", function () {
    $(this).closest(".dcs-gallery-item").remove();
  });

  $list.on("click", ".dcs-move-up", function () {
    var $item = $(this).closest(".dcs-gallery-item");
    var $prev = $item.prev(".dcs-gallery-item");
    if ($prev.length) $item.insertBefore($prev);
  });

  $list.on("click", ".dcs-move-down", function () {
    var $item = $(this).closest(".dcs-gallery-item");
    var $next = $item.next(".dcs-gallery-item");
    if ($next.length) $item.insertAfter($next);
  });
})(jQuery);
