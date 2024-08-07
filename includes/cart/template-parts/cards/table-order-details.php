<?php
$order_items = get_post_meta($post->ID, 'list_product', true);
$user_id = get_post_meta($post->ID, 'user_id', true);
$name_user = get_post_meta($post->ID, 'name_user', true);
$phone_user = get_post_meta($post->ID, 'phone_user', true);
$order_items = json_decode($order_items);
$active_address = (object)json_decode(get_post_meta($post->ID, 'active_address', true), true);
?>
<style>
    .table_order {
        width: 100%;
        background: #fff;
        margin: 30px 0;
    }

    .table_order thead th {
        text-align: right;
        padding: 1em;
        padding-right: 1em;
        font-weight: 400;
        color: #999;
        background: #f8f8f8;
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        user-select: none;
    }

    .table_order td {
        padding: 1.5em 1em 1em;
        text-align: right;
        line-height: 1.5em;
        vertical-align: top;
        border-bottom: 1px solid #f8f8f8;
    }

    .info-user-list {
        background: #fff;
        padding: 24px;
        border-radius: 12px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        text-align: center;
        gap: 30px;
    }

    .info-user-list li {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .box-adrees {
        margin-top: 50px;
    }

    .box-adrees .title-head {
        color: red;
        font-size: 16px;
        font-weight: bolder;
    }
</style>
<?php if (isset($order_items) && !empty($order_items)) { ?>
    <table style="width: 100%;" class="table_order">
        <thead>
            <tr>
                <th class="">شناسه محصول</th>
                <th class="">آیتم</th>
                <th class="">مبلغ</th>
                <th class="">تعداد </th>
                <th class="">واحد</th>
                <th class="">کیلو هر واحد </th>
                <th class="">مجموع</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order_items as $item) {
                $id = $item->ID;
                if ($item->unit_one) {
                    $total = $item->price * $item->count;
                } else {
                    $total = $item->price * $item->count * $item->kg;
                }
            ?>
                <tr>
                    <td>
                        <?= @$id ?>
                    </td>
                    <td>
                        <a href="<?= get_the_permalink($id) ?>" target="_blank"><?= get_the_title($id) ?></a>
                        <?php if (isset($item->category->term_id) && !empty($item->category->term_id)) { ?>
                            <div>
                                دسته :
                                <a href="<?= get_term_link($item->category->term_id) ?>" target="_blank"><?= $item->category->name ?></a>
                            </div>
                        <?php } ?>
                    </td>
                    <td>
                        <?= @number_format($item->price) . " " . 'تومان' ?>
                    </td>
                    <td>
                        <?= @number_format($item->count) .  @$item->unit_sale ?>
                    </td>
                    <td>
                        <?= @esc_attr($item->name_unit) ?>
                    </td>
                    <td>
                        <?= @esc_attr(number_format($item->kg)) ?>
                    </td>
                    <td>
                        <?= @number_format($total) . " " . 'تومان' ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } ?>

<div class="box-adrees">
    <span class="title-head">اطلاعات کاربر </span>
    <ul class="info-user-list">
        <li>
            <span class="title">شناسه کاربری : </span>
            <a href="<?= get_edit_user_link($user_id) ?>" target="_blank" class="content"><?= @$user_id ?></a>
        </li>
        <li>
            <span class="title">نام : </span>
            <span class="content"><?= @esc_attr($name_user) ?></span>
        </li>
        <li>
            <span class="title">شماره همراه : </span>
            <a href="tel:<?= @$phone_user ?>" class="content"><?= @esc_attr($phone_user) ?></a>
        </li>
    </ul>
</div>
<div class="box-adrees">
    <span class="title-head">آدرس </span>
    <ul class="info-user-list">
        <li>
            <span class="title">استان : </span>
            <span class="content"><?= @esc_attr($active_address->state) ?></span>
        </li>
        <li>
            <span class="title">شهر : </span>
            <span class="content"><?= @esc_attr($active_address->city) ?></span>
        </li>
        <li>
            <span class="title">گیرنده : </span>
            <span class="content"><?= @esc_attr($active_address->receiver) ?></span>
        </li>
        <li>
            <span class="title">کدپستی : </span>
            <span class="content"><?= @esc_attr($active_address->postal_code) ?></span>
        </li>
        <li>
            <span class="title">آدرس : </span>
            <span class="content"><?= @esc_attr($active_address->address) ?></span>
        </li>
        <li>
            <span class="title">لوکیشن : </span>
            <span class="content"><a href="https://www.google.com/maps?q=<?= @esc_attr($active_address->lat) ?>,<?= @esc_attr($active_address->lng) ?>" target="_blank">ادرس مشتری</a></span>
        </li>
    </ul>
</div>