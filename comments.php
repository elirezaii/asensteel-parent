<?php
defined('ABSPATH') || exit;
global $post;
if (!comments_open()) {
    return;
}
?>
<?php
$commenter    = wp_get_current_commenter();
$comment_form = array(
    /* translators: %s is product title */
    'title_reply'         => '',
    /* translators: %s is product title */
    'title_reply_to'      => esc_html__('Leave a Reply to %s', 'woocommerce'),
    'title_reply_before'  => '',
    'title_reply_after'   => '',
    'comment_notes_before' => '',
    'comment_notes_after' => '',
    'label_submit'        => 'ارسال',
    'logged_in_as'        => '',
    'comment_field'       => '',
    'submit_field' => '<p class="submit_field_box_comment">%1$s %2$s</p>'
);

$name_email_required = (bool) get_option('require_name_email', 1);
$fields              = array(
    'author' => array(
        'label'    => 'نام شما',
        'type'     => 'text',
        'value'    => $commenter['comment_author'],
        'required' => $name_email_required,
        'class' => "rounded-[15px] border border-[#e7f2f2] px-6 py-2 text-[#91afaf] text-[14px] font-bold focus:outline-none w-full min-h-[45px] shadow-comment-input"
    ),
    'email'  => array(
        'label'    => 'ایمیل شما',
        'type'     => 'email',
        'value'    => $commenter['comment_author_email'],
        'required' => $name_email_required,
        'class' => "rounded-[15px] border border-[#e7f2f2] px-6 py-2 text-[#91afaf] text-[14px] font-bold focus:outline-none w-full min-h-[45px] shadow-comment-input"
    ),
);

$comment_form['fields'] = array();

foreach ($fields as $key => $field) {
    $field_html  = '<div class="comment-form-' . esc_attr($key) . '">';

    if ($field['required']) {
        // $field_html .= '&nbsp;<span class="required">*</span>';
    }

    $field_html .= '<input class="' . esc_html($field['class']) . '" placeholder="' . esc_html($field['label']) . '" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" type="' . esc_attr($field['type']) . '" value="' . esc_attr($field['value']) . '" size="30" ' . ($field['required'] ? 'required' : '') . ' /></div>';

    $comment_form['fields'][$key] = $field_html;
}

$account_page_url = "#";
if ($account_page_url) {
    /* translators: %s opening and closing link tags respectively */
    $comment_form['must_log_in'] = '<p class="must-log-in">' . sprintf(esc_html__('You must be %1$slogged in%2$s to post a review.', 'woocommerce'), '<a href="' . esc_url($account_page_url) . '">', '</a>') . '</p>';
}

if (is_singular('experts')) {
    $comment_form['comment_field'] .=  '<div class="box-rating-comment box-rating-comment-css px-4 py-2 rounded-[15px] border border-[#e7f2f2] flex items-center gap-1 justify-between"><input type="hidden" name="rating" value="5"><span class="text-[14px] text-[#91afaf] font-bold tab:text-[13px]"><span class="lx:hidden">امتیاز شما نسبت به نحوه ارائه خدمات</span><span class="hidden lx:flex">امتیاز شما به خدمات</span></span><div class="flex items-center gap-2"><div class="rating-comment"><span class="item star-comment-icon"></span><span class="item star-comment-icon"></span><span class="item star-comment-icon"></span><span class="item star-comment-icon"></span><span class="item star-comment-icon"></span></div><ins class="text-[22px] text-[#233564] font-bold leading-[1]">5</ins><i class="icon-menu2 text-[14px] text-[#ff6600] "></i></div></div>';
}
$comment_form['comment_field'] .= '<p class="comment-form-comment textarea-wrap"><textarea class="rounded-[15px] border border-[#e7f2f2] px-6 py-8 text-[#91afaf] text-[13px] font-bold focus:outline-none w-full min-h-[45px] shadow-comment-input h-36" placeholder="دیدگاه خود را اینجا وارد نمایید ...." id="comment" name="comment" cols="45" rows="5" required></textarea></p>';

$comment_form["fields"]["cookies"] = '';
?>
<div class="comment-wrap">
    <div class="send-comment-wrap border-b border-[#e9edf3] pb-12 mb-12">
        <div class="flex items-center gap-3 mb-9 a-sm:mb-4">
            <span class='text-[26px] text-[#4e6b6b] font-black ml-4 a-sm:text-[18px]'>ارسال
                دیدگاه</span>
            <?php if (!is_user_logged_in()) { ?>
                <span class='text-[14px] text-[#91afaf] font-bold'>حساب کاربری دارید ،</span>
                <a class='text-[14px] text-[#233564] font-bold' href="<?= home_url() . "/my-account" ?>">ورود به حساب</a>
            <?php } ?>
        </div>

        <div id="review_form_wrapper">
            <div id="review_form" class="comment-respond flex items-stretch gap-11 a-sm:gap-3">
                <div class="flex flex-col items-center gap-5">
                    <img src="<?= THEME_URL ?>/assets/img/logo-comment.jpg" alt="" class="min-w-[45px] max-w-[45px] min-h-[45px] object-cover overflow-hidden rounded-[15px]">
                    <span class="w-[3px] bg-[#e7f0f0] rounded-md h-full"></span>
                </div>
                <?php comment_form(apply_filters('woocommerce_product_review_comment_form_args', $comment_form)); ?>
            </div>
        </div>

    </div>

    <div id="reviews" class="woocommerce-Reviews">
        <?php if (have_comments()) { ?>
            <div class="flex flex-wrap items-center justify-between mb-16 a-sm:mb-10">
                <span class='text-[16px] text-[#233564] font-bold a-sm:text-[14px]'>دیدگاه کاربران بر روی
                    این محتوا</span>
                <span class='text-[14px] text-[#679a9a] font-bold flex items-center gap-2'>
                    <ins class='text-[16px] text-[#233564] font-bold no-underline'><?= @get_comments_number() ?></ins>
                    دیدگاه ثبت شده است
                </span>
            </div>
        <?php } else { ?>
            <div class="flex flex-wrap items-center justify-between mb-16 a-sm:mb-10">
                <span class='text-[16px] text-[#233564] font-bold a-sm:text-[14px]'>دیدگاه کاربران بر روی
                    این محتوا</span>
                <span class='text-[14px] text-[#679a9a] font-bold flex items-center gap-2'>
                    بدون دیدگاه
                </span>
            </div>
        <?php  } ?>
        <div id="comments">
            <?php if (have_comments()) : ?>
                <div class="comments-wrapper">
                    <div class="cus-comnt-wrap single-pro-comment">
                        <div class="comments-wrapper">
                            <div class="comments-wrap">
                                <ul class="commentlist border-b border-[#e9edf3] pb-10 mb-10">
                                    <?php wp_list_comments('type=comment&callback=mytheme_comment'); ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                if (get_comment_pages_count() > 1 && get_option('page_comments')) :
                    echo '<div class="pagination-wrap">';
                    paginate_comments_links(
                        apply_filters(
                            'woocommerce_comment_pagination_args',
                            array(
                                'prev_text' => '<i class="icon icon-arrow-left"></i>',
                                'next_text' => '<i class="icon icon-arrow-left"></i>',
                                'type'      => '',
                            )
                        )
                    );
                    echo '</div>';
                endif;
                ?>
            <?php else : ?>
                <div class="bg-[#f6f9f9] rounded-[15px] flex flex-col justify-center items-start gap-4 h-[315px] pr-[14%] a-sm:h-[200px]">
                    <span class='text-[32px] text-[#b9d7d7] font-black a-sm:text-[22px]'>هنوز دیدگاه ثبت نشده
                        ...</span>
                    <a href="#CommentTop" class='text-[15px] text-[#ffffff] font-bold bg-[#29cd8d] rounded-[15px] px-5 py-3 a-sm:text-[14px]'>اولین
                        دیدگاه را
                        شما
                        بنویسید ...</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>