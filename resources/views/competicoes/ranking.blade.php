@extends('layouts.app')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 32px;">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 4px;">
                <span style="background: rgba(16, 185, 129, 0.1); color: #34d399; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-chart-line"></i> Tempo Real
                </span>
                <span style="color: #94a3b8; font-size: 0.85rem;">Mesa Diretora & Resultados</span>
            </div>
            <h1>Classificação Geral: Categoria Absoluto</h1>
            <p>Pontuações consolidadas, médias técnicas e critérios de desempate automatizados segundo o Artigo 35 do Regulamento.</p>
        </div>
        <div>
            <a href="{{ route('competicoes.index') }}" class="btn btn-secondary" style="background: #334155; border: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-home"></i> Menu Principal
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background-color: #064e3b; color: #34d399; padding: 14px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; border: 1px solid #047857;">
            <i class="fas fa-check-circle" style="margin-right: 6px;"></i> {{ session('success') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 32px;">
        
        <div style="background: #1e293b; border: 1px solid #475569; border-radius: 12px; padding: 20px; text-align: center; position: relative; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="position: absolute; top: -15px; left: 50%; transform: translateX(-50%); background: #94a3b8; color: #0f172a; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem; border: 3px solid #0f172a;">2º</div>
            <h3 style="color: #f8fafc; font-size: 1.1rem; margin-top: 10px; margin-bottom: 4px;">Micael de Souza</h3>
            <span style="color: #94a3b8; font-size: 0.8rem;">Apelido: "Ligeiro"</span>
            <div style="font-size: 1.8rem; font-weight: 700; color: #94a3b8; margin-top: 12px;">9.16 <span style="font-size: 0.9rem; font-weight: 400; color: #64748b;">Média</span></div>
        </div>

        <div style="background: #1e293b; border: 2px solid #eab308; border-radius: 12px; padding: 24px; text-align: center; position: relative; box-shadow: 0 20px 25px -5px rgba(234, 179, 8, 0.15); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="position: absolute; top: -18px; left: 50%; transform: translateX(-50%); background: #eab308; color: #0f172a; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1rem; border: 4px solid #0f172a; box-shadow: 0 0 15px rgba(234,179,8,0.4);">
                <i class="fas fa-crown"></i>
            </div>
            <h3 style="color: #f8fafc; font-size: 1.3rem; margin-top: 8px; margin-bottom: 4px;">Arthur Antunes</h3>
            <span style="color: #facc15; font-weight: 600; font-size: 0.85rem;">Apelido: "Zico"</span>
            <div style="font-size: 2.2rem; font-weight: 800; color: #facc15; margin-top: 10px;">9.33 <span style="font-size: 1rem; font-weight: 400; color: #94a3b8;">Média</span></div>
        </div>

        <div style="background: #1e293b; border: 1px solid #475569; border-radius: 12px; padding: 20px; text-align: center; position: relative; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="position: absolute; top: -15px; left: 50%; transform: translateX(-50%); background: #b45309; color: #fff; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem; border: 3px solid #0f172a;">3º</div>
            <h3 style="color: #f8fafc; font-size: 1.1rem; margin-top: 10px; margin-bottom: 4px;">Carlos Alberto</h3>
            <span style="color: #94a3b8; font-size: 0.8rem;">Apelido: "Faísca"</span>
            <div style="font-size: 1.8rem; font-weight: 700; color: #b45309; margin-top: 12px;">8.50 <span style="font-size: 0.9rem; font-weight: 400; color: #64748b;">Média</span></div>
        </div>
    </div>

    <div style="background: #1e293b; border: 1px solid #334155; border-radius: 12px; padding: 12px; overflow-x: auto; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem;">
            <thead>
                <tr style="border-bottom: 2px solid #334155;">
                    <th style="padding: 16px 12px; color: #94a3b8; font-weight: 600; width: 80px; text-align: center;">Pos.</th>
                    <th style="padding: 16px 12px; color: #94a3b8; font-weight: 600;">Atleta / Apelido</th>
                    <th style="padding: 16px 12px; color: #94a3b8; font-weight: 600; text-align: center;">Técnica</th>
                    <th style="padding: 16px 12px; color: #94a3b8; font-weight: 600; text-align: center;">Ritmo/Bateria</th>
                    <th style="padding: 16px 12px; color: #94a3b8; font-weight: 600; text-align: center;">Uniforme</th>
                    <th style="padding: 16px 12px; color: #facc15; font-weight: 600; text-align: center;">Média Final</th>
                    <th style="padding: 16px 12px; color: #94a3b8; font-weight: 600; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom: 1px solid #334155; background: rgba(234, 179, 8, 0.02);">
                    <td style="padding: 16px 12px; text-align: center; font-weight: bold; color: #eab308;"><i class="fas fa-medal"></i> 1º</td>
                    <td style="padding: 16px 12px; color: #f8fafc; font-weight: 500;">
                        Arthur Antunes <span style="color: #64748b; font-size: 0.85rem; margin-left: 6px;">"Zico"</span>
                    </td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">9.0</td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">9.0</td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">10.0</td>
                    <td style="padding: 16px 12px; text-align: center; font-weight: bold; color: #eab308; font-size: 1.05rem;">9.33</td>
                    <td style="padding: 16px 12px; text-align: center;">
                        <span style="background: rgba(16, 185, 129, 0.1); color: #34d399; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Classificado</span>
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #334155;">
                    <td style="padding: 16px 12px; text-align: center; font-weight: bold; color: #94a3b8;">2º</td>
                    <td style="padding: 16px 12px; color: #f8fafc; font-weight: 500;">
                        Micael de Souza <span style="color: #64748b; font-size: 0.85rem; margin-left: 6px;">"Ligeiro"</span>
                    </td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">8.5</td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">9.0</td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">10.0</td>
                    <td style="padding: 16px 12px; text-align: center; font-weight: bold; color: #f8fafc;">9.16</td>
                    <td style="padding: 16px 12px; text-align: center;">
                        <span style="background: rgba(16, 185, 129, 0.1); color: #34d399; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Classificado</span>
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid #334155;">
                    <td style="padding: 16px 12px; text-align: center; font-weight: bold; color: #b45309;">3º</td>
                    <td style="padding: 16px 12px; color: #f8fafc; font-weight: 500;">
                        Carlos Alberto <span style="color: #64748b; font-size: 0.85rem; margin-left: 6px;">"Faísca"</span>
                    </td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">8.0</td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">8.5</td>
                    <td style="padding: 16px 12px; text-align: center; color: #cbd5e1;">9.0</td>
                    <td style="padding: 16px 12px; text-align: center; font-weight: bold; color: #f8fafc;">8.50</td>
                    <td style="padding: 16px 12px; text-align: center;">
                        <span style="background: rgba(245, 158, 11, 0.1); color: #fbbf24; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Aguardando</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection