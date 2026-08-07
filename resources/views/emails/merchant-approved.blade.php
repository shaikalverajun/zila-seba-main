<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মার্চেন্ট আবেদন অনুমোদন - Zila Seba BD</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f6f9; padding: 40px 10px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
                    <!-- Header Banner with Brand Logo Badge -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); padding: 40px 25px 30px 25px;">
                            <!-- Logo Badge -->
                            <div style="display: inline-block; background: #ffffff; padding: 10px 20px; border-radius: 16px; margin-bottom: 15px; box-shadow: 0 6px 20px rgba(0,0,0,0.15);">
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td valign="middle" style="padding-right: 12px;">
                                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 11px; text-align: center; line-height: 40px; color: #ffffff; font-weight: 900; font-size: 19px;">
                                                ZS
                                            </div>
                                        </td>
                                        <td valign="middle" style="text-align: left;">
                                            <span style="color: #0f172a; font-size: 20px; font-weight: 900; letter-spacing: -0.5px; display: block; line-height: 1.1;">Zila Seba <span style="color: #10b981;">BD</span></span>
                                            <span style="color: #64748b; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-top: 2px;">Digital Service Portal</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <h1 style="color: #ffffff; margin: 5px 0 0 0; font-size: 22px; font-weight: 800;">মার্চেন্ট অনুমোদন বিজ্ঞপ্তি</h1>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 35px; text-align: center;">
                            <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 50px; display: inline-block; padding: 6px 18px; margin-bottom: 20px;">
                                <span style="color: #16a34a; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">✅ Approved</span>
                            </div>

                            <h2 style="color: #0f172a; margin: 0 0 15px 0; font-size: 22px; font-weight: 800;">অভিনন্দন! আবেদন অনুমোদিত হয়েছে!</h2>

                            <p style="font-size: 16px; color: #334155; margin: 0 0 10px 0;">প্রিয় {{ $merchant->user->name }},</p>

                            <p style="font-size: 15px; color: #475569; line-height: 1.7; margin: 0 0 20px 0;">
                                আপনার মার্চেন্ট আবেদন <strong style="color: #0f172a;">{{ $merchant->shop_name }}</strong> সফলভাবে যাচাই ও অনুমোদন করা হয়েছে। এখন থেকে আপনি জেলা হাটে পণ্য যোগ করতে এবং বিক্রয় শুরু করতে পারবেন।
                            </p>

                            <div style="margin: 30px 0;">
                                <a href="{{ url('/merchant') }}" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); color: #ffffff; padding: 14px 32px; text-decoration: none; border-radius: 8px; font-weight: 700; font-size: 14px; display: inline-block;">মার্চেন্ট ড্যাশবোর্ডে যান</a>
                            </div>

                            <p style="font-size: 13px; color: #64748b; line-height: 1.6; margin: 0;">
                                আপনার দোকান এখন জেলা হাটে দৃশ্যমান হবে। যেকোনো সমস্যায় আমাদের সাপোর্ট টিমের সাথে যোগাযোগ করুন।
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 25px 35px; background-color: #f8fafc; border-top: 1px solid #f1f5f9; text-align: center;">
                            <p style="margin: 0 0 5px 0; color: #64748b; font-size: 14px;">আপনাকে আমাদের পরিবারে স্বাগতম!</p>
                            <p style="margin: 0; color: #0f172a; font-size: 14px; font-weight: 700;">Zila Seba BD Team</p>
                            <p style="margin: 10px 0 0 0; color: #94a3b8; font-size: 11px;">© {{ date('Y') }} Zila Seba BD. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
