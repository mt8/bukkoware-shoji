<?php get_header(); ?>

<!-- ページタイトル -->
<section class="hero" style="padding: 4rem 0;">
    <div class="container">
        <h1>お問い合わせ</h1>
        <p>ご質問・ご相談はお気軽にお寄せください</p>
    </div>
</section>

<!-- お問い合わせ情報 -->
<section class="section">
    <div class="container">
        <h2>お問い合わせ方法</h2>
        <div class="grid">
            <div class="card">
                <h3>お電話でのお問い合わせ</h3>
                <p style="font-size: 1.2rem; color: #1e3a8a; font-weight: 600; margin: 1rem 0;">03-0000-0000</p>
                <p><strong>受付時間:</strong> 平日 9:00～18:00<br>（土日祝日・年末年始を除く）</p>
                <p style="font-size: 0.9rem; color: #6b7280; margin-top: 1rem;">
                    ※お急ぎの場合は、お電話でのお問い合わせをお勧めいたします。
                </p>
            </div>
            <div class="card">
                <h3>FAXでのお問い合わせ</h3>
                <p style="font-size: 1.2rem; color: #1e3a8a; font-weight: 600; margin: 1rem 0;">03-0000-0001</p>
                <p><strong>受付時間:</strong> 24時間受付</p>
                <p style="font-size: 0.9rem; color: #6b7280; margin-top: 1rem;">
                    ※FAXでお問い合わせの際は、必ず連絡先をご記入ください。
                </p>
            </div>
            <div class="card">
                <h3>メールでのお問い合わせ</h3>
                <p style="font-size: 1.2rem; color: #1e3a8a; font-weight: 600; margin: 1rem 0;">info@example.com</p>
                <p><strong>返信時間:</strong> 2営業日以内にご返信</p>
                <p style="font-size: 0.9rem; color: #6b7280; margin-top: 1rem;">
                    ※土日祝日にいただいたメールは翌営業日にご対応となります。
                </p>
            </div>
        </div>
    </div>
</section>

<!-- お問い合わせフォーム -->
<section class="section bg-gray">
    <div class="container">
        <h2>お問い合わせフォーム</h2>
        <div style="max-width: 800px; margin: 0 auto;">
            <!-- 壊れた実装 - フォーム処理がない（通常はWordPressのプラグインやPHP処理を使う） -->
            <form action="#" method="post" id="contact-form">
                <div class="form-group">
                    <label for="inquiry-type">お問い合わせ種類 <span style="color: #dc2626;">*</span></label>
                    <select id="inquiry-type" name="inquiry_type" required>
                        <option value="">選択してください</option>
                        <option value="machinery">機械・設備に関するお問い合わせ</option>
                        <option value="chemicals">化学製品に関するお問い合わせ</option>
                        <option value="food">食品・農産物に関するお問い合わせ</option>
                        <option value="consulting">貿易コンサルティングに関するお問い合わせ</option>
                        <option value="other">その他</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label for="company">会社名 <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="company" name="company" required>
                    </div>
                    <div class="form-group">
                        <label for="department">部署名</label>
                        <input type="text" id="department" name="department">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label for="name">お名前 <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="furigana">フリガナ</label>
                        <input type="text" id="furigana" name="furigana" placeholder="ヤマダ タロウ">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label for="email">メールアドレス <span style="color: #dc2626;">*</span></label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">電話番号</label>
                        <input type="tel" id="phone" name="phone" placeholder="03-0000-0000">
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">住所</label>
                    <input type="text" id="address" name="address">
                </div>

                <div class="form-group">
                    <label for="subject">件名 <span style="color: #dc2626;">*</span></label>
                    <input type="text" id="subject" name="subject" required placeholder="例：化学製品の輸入に関してご相談があります">
                </div>

                <div class="form-group">
                    <label for="message">お問い合わせ内容 <span style="color: #dc2626;">*</span></label>
                    <textarea id="message" name="message" required placeholder="具体的なお問い合わせ内容をご記入ください。
・取り扱い希望商品
・数量
・納期
・その他ご要望など

詳細にご記入いただけますと、より適切なご回答が可能です。"></textarea>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: flex-start; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" id="privacy" name="privacy" required style="margin-top: 0.2rem;">
                        <span style="font-size: 0.9rem; line-height: 1.6;">
                            <span style="color: #dc2626;">*</span>
                            <a href="#" style="color: #1e3a8a; text-decoration: underline;">プライバシーポリシー</a>に同意します。お客様の個人情報は、お問い合わせの対応以外には使用いたしません。
                        </span>
                    </label>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn" style="font-size: 1.1rem; padding: 1rem 3rem;">送信する</button>
                </div>
            </form>

            <!-- 送信完了メッセージ（JavaScript で表示制御） -->
            <div id="success-message" style="display: none; background: #dcfce7; border: 1px solid #16a34a; color: #166534; padding: 2rem; border-radius: 8px; text-align: center; margin-top: 2rem;">
                <h3 style="color: #166534; margin-bottom: 1rem;">お問い合わせありがとうございます</h3>
                <p>お問い合わせを受け付けました。（デモのため実際には送信されません）<br>
                通常は2営業日以内に担当者よりご連絡いたします。</p>
            </div>
        </div>
    </div>
</section>

<!-- 所在地・アクセス -->
<section class="section">
    <div class="container">
        <h2>所在地・アクセス</h2>
        <div class="grid">
            <div class="card">
                <h3>本社</h3>
                <p>
                    <strong>住所：</strong><br>
                    〒000-0000<br>
                    東京都XX区XX1-2-3<br>
                    ぶっこわれビル10階
                </p>
                <p>
                    <strong>アクセス：</strong><br>
                    ・駅 XX中央口より徒歩3分<br>
                </p>
            </div>
            <div class="card">
                <h3>大阪支社</h3>
                <p>
                    <strong>住所：</strong><br>
                    〒000-0000<br>
                    大阪府XX北区XX2-1-3<br>
                    ぶっこわれビル20階
                </p>
                <p>
                    <strong>TEL：</strong> 06-0000-0000<br>
                    <strong>FAX：</strong> 06-0000-0000
                </p>
            </div>
            <div class="card">
                <h3>営業時間</h3>
                <p>
                    <strong>平日：</strong> 9:00～18:00<br>
                    <strong>土日祝日：</strong> 休業<br>
                    <strong>年末年始：</strong> 12月29日～1月3日は休業
                </p>
                <p style="font-size: 0.9rem; color: #6b7280; margin-top: 1rem;">
                    ※緊急時のご連絡については、お問い合わせフォームまたはメールにてお受けしております。
                </p>
            </div>
        </div>
    </div>
</section>

<!-- よくあるお問い合わせ -->
<section class="section bg-gray">
    <div class="container">
        <h2>よくあるお問い合わせ</h2>
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; margin-bottom: 1rem;">
                <div style="background: #f9fafb; padding: 1.5rem; border-bottom: 1px solid #e5e7eb;">
                    <h3 style="margin: 0; color: #1e3a8a;">Q. 最小取引数量はありますか？</h3>
                </div>
                <div style="padding: 1.5rem; background: white;">
                    <p style="margin: 0;">A. 商品によって異なりますが、小ロットでの取引も可能です。まずはお気軽にご相談ください。</p>
                </div>
            </div>

            <div style="border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; margin-bottom: 1rem;">
                <div style="background: #f9fafb; padding: 1.5rem; border-bottom: 1px solid #e5e7eb;">
                    <h3 style="margin: 0; color: #1e3a8a;">Q. 納期はどのくらいかかりますか？</h3>
                </div>
                <div style="padding: 1.5rem; background: white;">
                    <p style="margin: 0;">A. 商品や仕向地によって異なりますが、一般的には発注から1～3ヶ月程度です。詳細はお問い合わせ時にお伝えいたします。</p>
                </div>
            </div>

            <div style="border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; margin-bottom: 1rem;">
                <div style="background: #f9fafb; padding: 1.5rem; border-bottom: 1px solid #e5e7eb;">
                    <h3 style="margin: 0; color: #1e3a8a;">Q. 輸出入に関する手続きはどこまでサポートしていただけますか？</h3>
                </div>
                <div style="padding: 1.5rem; background: white;">
                    <p style="margin: 0;">A. 通関手続き、輸送手配、保険手続きなど、輸出入に関する全ての手続きをトータルでサポートいたします。</p>
                </div>
            </div>

            <div style="border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
                <div style="background: #f9fafb; padding: 1.5rem; border-bottom: 1px solid #e5e7eb;">
                    <h3 style="margin: 0; color: #1e3a8a;">Q. 見積もりは無料ですか？</h3>
                </div>
                <div style="padding: 1.5rem; background: white;">
                    <p style="margin: 0;">A. はい、お見積もりは無料です。お気軽にお問い合わせください。詳細な仕様をお教えいただければ、より正確なお見積もりをご提供できます。</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>