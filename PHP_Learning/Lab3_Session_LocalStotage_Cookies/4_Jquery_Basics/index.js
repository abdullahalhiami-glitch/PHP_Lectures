// الانتظار حتى يصبح مستند HTML جاهزًا بالكامل قبل تنفيذ الأكواد
$(document).ready(function () {
  $("#btnChangeText").click(function () {
    $("#demoText").text("تم تغيير النص بنجاح باستخدام دالة .text()!");
  });

  $("#btnChangeHtml").click(function () {
    $("#demoText").html(
      "تم إدراج <u>تنسيق HTML</u> و <strong>نص عريض</strong> باستخدام .html()!"
    );
  });

  $("#btnToggleClass").click(function () {
    $("#demoText").toggleClass("highlight");
  });

  $("#btnCss").click(function () {
    $("#demoText").css({
      color: "#c1121f",
      "font-size": "18px",
      "font-weight": "bold",
    });
  });

  // --- القسم الثاني: التأثيرات البصرية ---

  // عند النقر على زر إخفاء الصندوق
  $("#btnHide").click(function () {
    $("#effectBox").hide(400); // إخفاء effectBox تدريجيًا خلال 400 مللي ثانية
  });

  $("#btnShow").click(function () {
    $("#effectBox").show(400); // إظهار effectBox تدريجيًا خلال 400 مللي ثانية
  });

  // عند النقر على زر التلاشي
  $("#btnFade").click(function () {
    $("#effectBox").fadeToggle(500); // تبديل إظهار وإخفاء effectBox بتأثير التلاشي خلال 500 مللي ثانية
  });

  // عند النقر على زر الانزلاق
  $("#btnSlide").click(function () {
    // تبديل إظهار وإخفاء effectBox بتأثير الانزلاق الرأسي خلال 500 مللي ثانية
    $("#effectBox").slideToggle(500);
  });

  // --- القسم الثالث: الأحداث (Events) ---

  // عند رفع الإصبع عن الزر أثناء الكتابة داخل حقل liveInput
  $("#liveInput").on("keyup", function () {
    let value = $(this).val(); // قراءة القيمة الحالية للحقل
    if (value !== "") {
      $("#livePreview").text(value);
    } else {
      // إذا كان الحقل فارغًا، نعرض الشرطات الافتراضية
      $("#livePreview").text("---");
    }
  });

  // عند التركيز على حقل الإدخال liveInput
  $("#liveInput").focus(function () {
    // تغيير لون خلفية الحقل إلى أصفر فاتح
    $(this).css("background-color", "#fff9db");
  });

  // عند الخروج من التركيز عن حقل الإدخال liveInput
  $("#liveInput").blur(function () {
    // إعادة لون خلفية الحقل إلى الأبيض
    $(this).css("background-color", "#ffffff");
  });
  // --- القسم الرابع: إضافة وحذف العناصر ---
  $("#btnAddStudent").click(function () {
    // قراءة اسم الطالب وإزالة المسافات الزائدة من البداية والنهاية
    let name = $("#studentItem").val().trim();
    if (name === "") {
      return;
    }
    $("#studentsList").append(
      "<li><span>" +
        name +
        "</span> <button class='danger delete-btn'>حذف</button></li>"
    );
    $("#studentItem").val("");
  });
  $("#studentsList").on("click", ".delete-btn", function () {
    // الوصول إلى العنصر الأب (li) وإخفاؤه بالتلاشي ثم حذفه من الصفحة
    $(this)
      .parent()
      .fadeOut(300, function () {
        $(this).remove();
      });
  });
});
