const TrashZone = {
    init: function() {

        // Create trash zone element
        const trashZone = document.createElement('div');
        trashZone.id = 'trash-zone';
        trashZone.innerHTML = `
            <div class="trash-icon">🗑️</div>
            <div class="trash-text">Glisser ici pour supprimer</div>
        `;

        //trash styles
        trashZone.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 220px;
            height: 80px;
            background: linear-gradient(135deg, #ff4444, #cc3333);
            color: white;
            border: 3px dashed #fff;
            border-radius: 15px;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            cursor: pointer;
            pointer-events: auto !important; /* Make sure it can receive mouse events */
        `;

        // another style
        const style = document.createElement('style');
        style.textContent = `
            #trash-zone .trash-icon {
                font-size: 24px;
                margin-bottom: 5px;
            }
            
            #trash-zone .trash-text {
                font-size: 12px;
                text-align: center;
                line-height: 1.2;
            }
            
            #trash-zone.drag-active {
                display: flex !important;
                animation: pulse 1s infinite;
            }
            
            #trash-zone.drag-over {
                background: linear-gradient(135deg, #ff6666, #ff4444);
                transform: scale(1.1);
                border-color: #ffff00;
                box-shadow: 0 6px 30px rgba(255,68,68,0.5);
            }
            
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.05); }
                100% { transform: scale(1); }
            }
        `;
        document.head.appendChild(style);

        document.body.appendChild(trashZone);

        // Add event listeners for visual feedback
        this.addEventListeners(trashZone);
    },

    addEventListeners: function(trashZone) {

        trashZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            trashZone.classList.add('drag-over');
        });

        trashZone.addEventListener('dragleave', function(e) {
            trashZone.classList.remove('drag-over');
        });

        trashZone.addEventListener('drop', function(e) {
            e.preventDefault();
            trashZone.classList.remove('drag-over');
        });

        document.addEventListener('mouseup', function() {
            setTimeout(() => {
                trashZone.style.display = 'none';
                trashZone.classList.remove('drag-active', 'drag-over');
            }, 50);
        });
    }
};
